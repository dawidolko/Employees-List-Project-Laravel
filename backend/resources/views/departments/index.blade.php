{{-- Nine departments on one page: head count over the years, and the spread of the pay on one shared axis. --}}
@php
    $people = $departments->sum('people');
    $paid = $departments->filter(fn ($department) => $department['people']);
    $scale = new \App\Support\Scale($paid->min('pay.lowest') ?? 0, $paid->max('pay.highest') ?? 1, 5);
    $most = max(1, $departments->flatMap(fn ($department) => $department['years'])->max());
    $best = $paid->sortByDesc('pay.middle')->first();
@endphp
@extends('layouts.app', [
    'pageTitle' => 'Departments',
    'pageDescription' => 'The departments side by side: how many people work in each, how that changed over the years, and the range of the pay.',
])

@section('content')
<div class="band">
    <div class="wrap band__in">
        <h1>Departments</h1>
        <p>{{ number_format($people) }} people work in {{ $departments->count() }} departments. @if ($best)The largest is {{ $departments->first()['name'] }}, and the highest median pay is in {{ $best['name'] }}.@endif</p>
    </div>
</div>

<div class="wrap">
    <div class="sheet sheet--first">
        <table class="units">
            <caption class="quiet">Departments with their head count, its change since {{ $span[0] }}, and the pay of the people who work there now.</caption>
            <thead>
                <tr>
                    <th scope="col">Department</th>
                    <th scope="col" class="num">Working now</th>
                    <th scope="col">Since {{ $span[0] + 1 }}</th>
                    <th scope="col">Pay
                        <span class="axis" aria-hidden="true">@foreach ($scale->ticks() as $value)<span style="left:{{ $scale->at($value) }}%">{{ $scale::short($value) }}</span>@endforeach</span>
                    </th>
                    <th scope="col" class="num">Median</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departments as $department)
                    <tr>
                        <th scope="row">
                            <a href="{{ route('employees.index', ['status' => 'current', 'department' => $department['number']]) }}">{{ $department['name'] }}</a>
                            <small>{{ collect($department['positions'])->take(2)->map(fn ($position) => $position['people'].' '.str($position['title'])->plural($position['people']))->implode(', ') }}</small>
                        </th>
                        <td class="num" data-label="Working now"><b>{{ number_format($department['people']) }}</b><small>{{ number_format($department['left']) }} left</small></td>
                        <td class="units__years" data-label="Since {{ $span[0] + 1 }}">
                            <svg width="100%" height="36" role="img" aria-label="{{ reset($department['years']) }} people at the start of {{ array_key_first($department['years']) }}, {{ end($department['years']) }} at the start of {{ array_key_last($department['years']) }}">
                                @foreach (array_values($department['years']) as $index => $count)
                                    @php $wide = 100 / count($department['years']); $tall = max(1, 36 * $count / $most); @endphp
                                    <rect x="{{ round($index * $wide, 2) }}%" width="{{ round($wide - .9, 2) }}%" y="{{ round(36 - $tall, 1) }}" height="{{ round($tall, 1) }}"><title>{{ array_keys($department['years'])[$index] }}: {{ $count }}</title></rect>
                                @endforeach
                            </svg>
                        </td>
                        <td class="units__pay" data-label="Pay">
                            @if ($department['people'])
                                <span class="quiet">From {{ number_format($department['pay']['lowest']) }} to {{ number_format($department['pay']['highest']) }}, half of the people between {{ number_format($department['pay']['quarter']) }} and {{ number_format($department['pay']['upper']) }}</span>
                                @include('partials.spread', ['pay' => $department['pay']])
                                <span class="units__ends" aria-hidden="true"><span>{{ number_format($department['pay']['lowest']) }}</span><span>{{ number_format($department['pay']['highest']) }}</span></span>
                            @endif
                        </td>
                        <td class="num" data-label="Median">{{ $department['people'] ? number_format($department['pay']['middle']) : 'None' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="hint under-table">In the pay column the line goes from the lowest to the highest pay, the bar holds the middle half of the people, and the mark is the median. The columns under “Since {{ $span[0] + 1 }}” count the people on 1 January of every year.</p>
</div>
@endsection
