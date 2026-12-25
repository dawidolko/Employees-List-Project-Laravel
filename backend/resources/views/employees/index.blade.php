{{-- The directory. Everything works as plain links and one form; public/js/directory.js refreshes the parts marked with data-live while the visitor types. --}}
@php
    use App\Support\Asset;
    use App\Support\Timeline;

    $list = route('employees.index');
    $line = new Timeline(...$span);
    $order = ($sort === 'name' ? [] : ['sort' => $sort]) + ($direction === 'asc' ? [] : ['dir' => $direction]);
    $link = fn (array $query) => $query ? $list.'?'.http_build_query($query) : $list;
    $without = fn (array $names) => $link(array_diff_key($filters, array_flip($names)) + $order);
    $total = $employees->total();
    $statuses = ['' => 'Everyone', 'current' => 'Working now', 'former' => 'Left'];
    $genders = ['' => 'Any', 'F' => 'Women', 'M' => 'Men'];
    $chips = collect([
        'q' => isset($filters['q']) ? '“'.$filters['q'].'”' : null,
        'status' => isset($filters['status']) ? $statuses[$filters['status']] : null,
        'department' => isset($filters['department']) ? $departments[$filters['department']] : null,
        'gender' => isset($filters['gender']) ? $genders[$filters['gender']] : null,
        'salary_min' => isset($filters['salary_min']) ? 'Paid '.number_format($filters['salary_min']).' or more' : null,
        'salary_max' => isset($filters['salary_max']) ? 'Paid '.number_format($filters['salary_max']).' or less' : null,
    ])->filter();
    $messages = collect([session('error')])->merge($wrong->all())->merge($errors->all())->filter()->unique();
    $bins = $facets['pay'];
    $lowest = $bins ? min(array_keys($bins)) : 0;
    $highest = $bins ? max(array_keys($bins)) : 0;
    $columns = ($highest - $lowest) / \App\Support\Directory::PAY_STEP + 1;
    $pdfRows = config('demo.pdf_rows');
@endphp
@extends('layouts.app', ['canonical' => route('home')])

@push('scripts')
    <script src="{{ Asset::url('js/directory.js') }}" defer></script>
@endpush

@section('content')
<div class="band">
    <div class="wrap band__in">
        <h1>Employee directory</h1>
        <p>{{ number_format($everybody['']) }} people, {{ number_format($everybody['current']) }} of them working here now. Find a person and see their positions and pay since {{ $span[0] }}.</p>
        <form class="search" id="filters" action="{{ $list }}" method="GET" role="search">
            <label class="quiet" for="q">Search by name or employee number</label>
            @include('partials.icon', ['name' => 'search'])
            <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="60" placeholder="Name or employee number" autocomplete="off" spellcheck="false">
            @if ($order)
                @foreach ($order as $name => $value)<input type="hidden" name="{{ $name }}" value="{{ $value }}">@endforeach
            @endif
            <button class="button no-js" type="submit">Search</button>
        </form>
    </div>
</div>

<div class="wrap directory">
    <aside class="facets" id="facets" aria-label="Filters">
        <div class="facets__top">
            <h2>Filters</h2>
            <button class="tool js-only" type="button" id="facets-close">@include('partials.icon', ['name' => 'x'])<span class="quiet">Close the filters</span></button>
        </div>

        @foreach ([
            ['Status', 'status', $statuses, $facets['status']],
            ['Department', 'department', ['' => 'All departments'] + $departments->all(), $facets['department'] + ['' => array_sum($facets['department'])]],
        ] as [$heading, $name, $choices, $numbers])
            <fieldset class="facet">
                <legend>{{ $heading }}</legend>
                @foreach ($choices as $value => $label)
                    <label class="choice">
                        <input type="radio" name="{{ $name }}" value="{{ $value }}" form="filters" @checked(($filters[$name] ?? '') === (string) $value)>
                        <span>{{ $label }}</span>
                        <span class="choice__count" data-live="{{ $name }}-{{ $value }}">{{ number_format($numbers[$value] ?? 0) }}</span>
                    </label>
                @endforeach
            </fieldset>
        @endforeach

        <fieldset class="facet">
            <legend>Pay a year</legend>
            <div data-live="pay">
                @if ($bins)
                    <svg class="bins" width="100%" height="56" role="img" aria-label="How the pay spreads: {{ collect($bins)->map(fn ($people, $from) => number_format($people).' from '.number_format($from))->implode(', ') }}">
                        @foreach ($bins as $from => $people)
                            @php
                                $tall = max(2, 56 * $people / max($bins));
                                $inside = $from + \App\Support\Directory::PAY_STEP > ($filters['salary_min'] ?? 0) && $from <= ($filters['salary_max'] ?? PHP_INT_MAX);
                            @endphp
                            <rect class="{{ $inside ? '' : 'out' }}" x="{{ round(100 * (($from - $lowest) / \App\Support\Directory::PAY_STEP) / $columns, 2) }}%" width="{{ round(100 / $columns - 1.2, 2) }}%" y="{{ 56 - $tall }}" height="{{ $tall }}"><title>{{ number_format($from) }} to {{ number_format($from + \App\Support\Directory::PAY_STEP - 1) }}: {{ $people }}</title></rect>
                        @endforeach
                    </svg>
                    <p class="bins__ends" aria-hidden="true"><span>{{ number_format($lowest) }}</span><span>{{ number_format($highest + \App\Support\Directory::PAY_STEP) }}</span></p>
                @else
                    <p class="hint">No pay to show for these filters.</p>
                @endif
            </div>
            <div class="range">
                @foreach (['salary_min' => 'From', 'salary_max' => 'To'] as $name => $label)
                    <label>{{ $label }}
                        <input type="number" inputmode="numeric" name="{{ $name }}" value="{{ $filters[$name] ?? '' }}" min="0" step="1000" form="filters" @if ($wrong->has($name)) aria-invalid="true" aria-describedby="wrong" @endif>
                    </label>
                @endforeach
            </div>
            <p class="field-error" id="range-error" role="alert" hidden></p>
        </fieldset>

        <fieldset class="facet facet--row">
            <legend>Gender</legend>
            @foreach ($genders as $value => $label)
                <label class="choice">
                    <input type="radio" name="gender" value="{{ $value }}" form="filters" @checked(($filters['gender'] ?? '') === (string) $value)>
                    <span>{{ $label }}</span>
                    <span class="choice__count" data-live="gender-{{ $value }}">{{ number_format($value === '' ? array_sum($facets['gender']) : ($facets['gender'][$value] ?? 0)) }}</span>
                </label>
            @endforeach
        </fieldset>

        <button class="button no-js" type="submit" form="filters">Apply the filters</button>
        <button class="button button--main facets__done js-only" type="button" id="facets-done">Show <span data-live="done">{{ number_format($total) }}</span> people</button>
    </aside>

    <section class="results" id="results" aria-labelledby="count">
        @if ($messages->isNotEmpty())
            <div class="note note--bad" role="alert" id="wrong">
                @include('partials.icon', ['name' => 'alert'])
                <div>@foreach ($messages as $message)<p>{{ $message }}</p>@endforeach</div>
            </div>
        @endif
        <div class="note note--bad" role="alert" id="offline" hidden>
            @include('partials.icon', ['name' => 'alert'])
            <p>The list did not load. Check the connection. <button class="text-button" type="button" id="again">Try again</button></p>
        </div>

        <div class="results__bar">
            <h2 id="count" data-live="count" aria-live="polite">{{ number_format($total) }} {{ str('person')->plural($total) }}</h2>
            <button class="button js-only facets__open" type="button" id="facets-open" aria-controls="facets" aria-expanded="false">@include('partials.icon', ['name' => 'filter'])Filters<span data-live="used">{{ $chips->except('q')->count() ? ' ('.$chips->except('q')->count().')' : '' }}</span></button>
            <label class="sort-by">Sort by
                <select id="sort-by" class="select">
                    @foreach (['name' => 'Name, A to Z', 'name-desc' => 'Name, Z to A', 'salary-desc' => 'Pay, highest first', 'salary' => 'Pay, lowest first', 'hired' => 'Longest here', 'hired-desc' => 'Newest', 'department' => 'Department', 'position' => 'Position'] as $value => $label)
                        <option value="{{ $value }}" @selected($value === $sort.($direction === 'desc' ? '-desc' : ''))>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <div data-live="export">
                @if ($total)
                    <details class="menu">
                        <summary class="button">@include('partials.icon', ['name' => 'download'])Export</summary>
                        <div class="menu__panel">
                            <p>{{ $total === 1 ? 'The one person' : 'All '.number_format($total).' people' }} on this list, in this order. To export only some of them, tick their rows.</p>
                            <a class="button" href="{{ route('employees.export.csv', $filters + $order) }}" download>CSV file</a>
                            @if ($total <= $pdfRows)
                                <a class="button" href="{{ route('employees.export.pdf', $filters + $order) }}" download>PDF file</a>
                            @else
                                <p class="hint">A PDF can hold up to {{ number_format($pdfRows) }} people. Narrow the list down to get one.</p>
                            @endif
                        </div>
                    </details>
                @endif
            </div>
        </div>

        <div data-live="chips">
            @if ($chips->isNotEmpty())
                <ul class="chips" aria-label="Filters in use">
                    @foreach ($chips as $name => $label)
                        <li><a class="chip" href="{{ $without([$name]) }}" data-go><span class="quiet">Remove the filter </span>{{ $label }}@include('partials.icon', ['name' => 'x'])</a></li>
                    @endforeach
                    @if ($chips->count() > 1)
                        <li><a class="chip chip--clear" href="{{ $link($order) }}" data-go>Clear all</a></li>
                    @endif
                </ul>
            @endif
        </div>

        <div class="sheet" id="list" data-live="list" data-total="{{ $total }}" data-pdf-rows="{{ $pdfRows }}" data-csv="{{ route('employees.export.csv') }}" data-pdf="{{ route('employees.export.pdf') }}">
            @if ($total)
                <table class="people">
                    <caption class="quiet">Employees. The career column shows the time from {{ $span[0] }} to {{ $span[1] - 1 }}.</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="people__tick js-only"><input type="checkbox" id="tick-page" aria-label="Tick everybody on this page"></th>
                            @foreach (['name' => 'Name', 'position' => 'Position', 'department' => 'Department', 'hired' => 'Career', 'salary' => 'Pay'] as $key => $label)
                                @php
                                    $active = $sort === $key;
                                    $first = $key === 'salary' ? 'desc' : 'asc';
                                    $next = $active ? ($direction === 'asc' ? 'desc' : 'asc') : $first;
                                @endphp
                                <th scope="col" class="people__{{ $key }}" @if ($active) aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
                                    <a href="{{ $link($filters + ['sort' => $key, 'dir' => $next]) }}" data-go data-keep aria-description="{{ $key === 'hired' ? 'Sort by the day of joining' : 'Sort by this column' }}">{{ $label }}<svg class="arrows" viewBox="0 0 10 14" aria-hidden="true"><path class="arrows__up" d="M5 0 9 5H1z"/><path class="arrows__down" d="M5 14 1 9h8z"/></svg></a>
                                    @if ($key === 'hired')
                                        <span class="axis" aria-hidden="true">
                                            @foreach ($line->ticks() as $year)<span style="left:{{ $line->at($year.'-01-01') }}%">{{ $year }}</span>@endforeach
                                        </span>
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td class="people__tick js-only"><input type="checkbox" class="tick" value="{{ $employee->emp_no }}" aria-label="Tick {{ $employee->full_name }}"></td>
                                <th scope="row" class="people__name"><a href="{{ route('employees.show', $employee->emp_no) }}">{{ $employee->first_name }} <b>{{ $employee->last_name }}</b></a>@unless ($employee->is_current)<small>left {{ substr($employee->left_on, 0, 4) }}</small>@endunless</th>
                                <td class="people__position">{{ $employee->title_name ?? 'No position' }}</td>
                                <td class="people__department">{{ $employee->department_name ?? 'No department' }}</td>
                                <td class="people__hired"><span class="quiet">Joined {{ Timeline::day($employee->hire_date) }}, {{ $employee->titles->count() }} {{ str('position')->plural($employee->titles->count()) }}</span>@include('partials.strip')</td>
                                <td class="people__salary">{{ $employee->last_salary ? number_format($employee->last_salary->salary) : 'None' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty">
                    <h3>Nobody matches {{ $chips->count() > 1 ? 'all of these filters' : 'this' }}</h3>
                    @php
                        $ways = $chips->map(fn ($label, $name) => app(\App\Support\Directory::class)->count(array_diff_key($filters, [$name => 0])))->filter();
                    @endphp
                    @if ($ways->isNotEmpty() && $chips->count() > 1)
                        <p>Take one away and there is somebody again:</p>
                        <ul>
                            @foreach ($ways as $name => $people)
                                <li><a href="{{ $without([$name]) }}" data-go>Without {{ $name === 'q' ? 'the search for ' : '' }}{{ $chips[$name] }}</a>: {{ number_format($people) }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>Check the spelling, or try a part of the name.</p>
                    @endif
                    <p><a class="button" href="{{ $list }}" data-go>Show everyone</a></p>
                </div>
            @endif
        </div>

        <div class="under" data-live="under">
            @if ($total)
                <p class="legend" aria-hidden="true">
                    <span><i class="step--1"></i>First position</span><span><i class="step--2"></i>second</span><span><i class="step--3"></i>third</span><span><i class="step--4"></i>fourth and later</span><span><i class="step--gone"></i>Has left</span>
                </p>
            @endif
            {{ $employees->onEachSide(1)->links('partials.pages') }}
        </div>
    </section>
</div>

<div class="picked" id="picked" role="region" aria-label="Ticked people" hidden>
    <p><b id="picked-count" aria-live="polite"></b> <button class="text-button" type="button" id="picked-all" hidden></button></p>
    <div>
        <a class="button button--main" id="picked-csv" href="#" download>Export CSV</a>
        <a class="button" id="picked-pdf" href="#" download>Export PDF</a>
        <button class="button" type="button" id="picked-none">Untick</button>
    </div>
    <p class="hint" id="picked-note" hidden></p>
</div>
@endsection
