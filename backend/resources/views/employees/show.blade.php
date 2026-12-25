{{-- One person: who they are, how the pay grew with every position, and where that pay stands in the department. --}}
@php
    use App\Support\Asset;
    use App\Support\Timeline;

    $latest = $career->last();
    $first = $career->first();
    $grown = $first ? round(100 * ($latest['salary'] / $first['salary'] - 1)) : null;
    $raises = $career->whereNotNull('change');
    $stay = $employee->stay($span[1]);
    $before = url()->previous();
    $path = trim((string) parse_url($before, PHP_URL_PATH), '/');
    $back = parse_url($before, PHP_URL_HOST) === request()->getHost() && in_array($path, ['', 'employees', 'departments'], true) ? $before : route('home');
@endphp
@extends('layouts.app', [
    'pageTitle' => $employee->full_name,
    'pageDescription' => $employee->full_name.': pay, positions and departments from '.substr($employee->hire_date, 0, 4).' to '.($employee->left_on ? substr($employee->left_on, 0, 4) : 'today').'.',
])

@push('scripts')
    <script src="{{ Asset::url('js/career.js') }}" defer></script>
@endpush

@section('content')
<div class="band band--person">
    <div class="wrap band__in">
        <a class="back" href="{{ $back }}">@include('partials.icon', ['name' => 'left'])Back to {{ $path === 'departments' ? 'the departments' : 'the list' }}</a>
        <h1>{{ $employee->full_name }}</h1>
        <p>{{ $employee->title_name ?? 'No position' }}, {{ $employee->department_name ?? 'no department' }}.
            @if ($employee->is_current)
                Works here since {{ Timeline::day($employee->hire_date) }}, {{ $stay }}.
            @else
                Worked here from {{ Timeline::day($employee->hire_date) }}, left on {{ Timeline::day($employee->left_on) }} after {{ $stay }}.
            @endif
        </p>
        <a class="button band__act" href="{{ route('employees.export.employee.pdf', $employee->emp_no) }}" download>@include('partials.icon', ['name' => 'download'])Export PDF</a>
    </div>
</div>

<div class="wrap person">
    <section class="person__main" aria-labelledby="pay-heading">
        <h2 id="pay-heading">Pay and positions</h2>
        @if ($career->isNotEmpty())
            @include('partials.career')
        @else
            <p>No pay is recorded for this person.</p>
        @endif
    </section>

    <section class="person__facts" aria-labelledby="facts-heading">
        <h2 id="facts-heading">In numbers</h2>
        <dl>
            @if ($latest)
                <div class="big"><dt>{{ $employee->is_current ? 'Pay now' : 'Last pay' }}</dt><dd>{{ number_format($latest['salary']) }}</dd></div>
                <div><dt>First pay, {{ substr($first['from'], 0, 4) }}</dt><dd>{{ number_format($first['salary']) }}</dd></div>
                @if ($raises->isNotEmpty())
                    <div><dt>Grown by</dt><dd>{{ $grown }}%</dd></div>
                    <div><dt>Average raise</dt><dd>{{ number_format($raises->avg('change'), 1) }}%</dd></div>
                @endif
                <div><dt>Total of all salaries</dt><dd>{{ number_format($employee->total_salaries) }}</dd></div>
            @endif
            <div><dt>Status</dt><dd>{{ $employee->is_current ? 'Working' : 'Left' }}</dd></div>
            <div><dt>Gender</dt><dd>{{ $employee->gender === 'F' ? 'Female' : 'Male' }}</dd></div>
            <div><dt>Employee number</dt><dd class="plain">{{ $employee->emp_no }}</dd></div>
        </dl>
    </section>

    <section class="person__history" aria-labelledby="history-heading">
        <h2 id="history-heading">Pay history</h2>
        <div class="table-box">
            <table class="history">
                <thead><tr><th scope="col">From</th><th scope="col">Position</th><th scope="col">Department</th><th scope="col" class="num">Pay</th><th scope="col" class="num">Raise</th></tr></thead>
                <tbody>
                    @foreach ($career->reverse() as $step)
                        <tr @class(['is-step' => $step['promoted']])>
                            <td>{{ Timeline::day($step['from']) }}</td>
                            <td>{{ $step['title'] }}</td>
                            <td>{{ $step['department'] }}</td>
                            <td class="num">{{ number_format($step['salary']) }}</td>
                            <td class="num">{{ $step['change'] === null ? 'First pay' : ($step['change'] > 0 ? '+' : '').number_format($step['change'], 1).'%' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="person__side">
        @if ($standing && $spread)
            @php $scale = new \App\Support\Scale($spread['pay']['lowest'], $spread['pay']['highest'], 4); @endphp
            <section aria-labelledby="standing-heading">
                <h2 id="standing-heading">Pay in {{ $spread['name'] }}</h2>
                <p>{{ $employee->first_name }} earns more than {{ number_format($standing['below']) }} of the {{ number_format($standing['people']) }} people who work in {{ $spread['name'] }} now.</p>
                @include('partials.spread', ['pay' => $spread['pay'], 'mine' => $latest['salary']])
                <div class="scale-names" aria-hidden="true">@foreach ($scale->ticks() as $value)<span style="left:{{ $scale->at($value) }}%">{{ $scale::short($value) }}</span>@endforeach</div>
                <p class="hint">Bar: the middle half of the department. Mark: the median, {{ number_format($spread['pay']['middle']) }}. Dot: {{ $employee->first_name }}.</p>
            </section>
        @endif
        @if ($colleagues->isNotEmpty())
            <section aria-labelledby="colleagues-heading">
                <h2 id="colleagues-heading">{{ str($employee->title_name)->plural() }} in {{ $employee->department_name }}</h2>
                <ul class="names">
                    @foreach ($colleagues as $colleague)
                        <li><a href="{{ route('employees.show', $colleague->emp_no) }}">{{ $colleague->first_name }} <b>{{ $colleague->last_name }}</b></a><span>since {{ substr($colleague->hire_date, 0, 4) }}</span></li>
                    @endforeach
                </ul>
                <p><a href="{{ route('employees.index', ['status' => 'current', 'department' => $employee->last_department->dept_no]) }}">Everyone in {{ $employee->department_name }} ({{ number_format($position) }})</a></p>
            </section>
        @endif
    </div>
</div>
@endsection
