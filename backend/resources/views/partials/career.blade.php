{{-- The pay of one person as steps over the years, with the positions and departments under it on the same axis. Drawn on the server; public/js/career.js adds the reading line. --}}
@php
    $end = $employee->is_current ? $span[1] : (int) substr($employee->left_on, 0, 4) + 1;
    $line = new \App\Support\Timeline((int) substr($employee->hire_date, 0, 4), $end);
    $pay = new \App\Support\Scale($career->min('salary'), $career->max('salary'));
    $y = fn (int $salary) => 100 - $pay->at($salary);
    $still = \App\Models\Employee::STILL;
    $first = $career->first();
    $latest = $career->last();
@endphp
<div class="career" id="career" data-steps="{{ $career->map(fn ($step) => [
    'from' => $line->at($step['from']),
    'to' => $line->at($step['to']),
    'when' => \App\Support\Timeline::day($step['from']).' to '.($step['to'] ? \App\Support\Timeline::day($step['to']) : 'now'),
    'pay' => number_format($step['salary']),
    'change' => $step['change'] === null ? 'First pay' : ($step['change'] >= 0 ? '+' : '').$step['change'].'%',
    'title' => $step['title'],
    'department' => $step['department'],
    'y' => $y($step['salary']),
])->toJson() }}">
    <div class="career__plot" id="career-plot">
        <svg width="100%" height="100%" role="img" aria-label="Pay over time: from {{ number_format($first['salary']) }} in {{ substr($first['from'], 0, 4) }} to {{ number_format($latest['salary']) }} in {{ substr($latest['from'], 0, 4) }}. Every value is in the pay history table.">
            @foreach ($pay->ticks() as $value)
                <line class="grid" x1="0" x2="100%" y1="{{ $y($value) }}%" y2="{{ $y($value) }}%" />
            @endforeach
            @foreach ($line->ticks(8) as $year)
                <line class="grid grid--soft" x1="{{ $line->at($year.'-01-01') }}%" x2="{{ $line->at($year.'-01-01') }}%" y1="0" y2="100%" />
            @endforeach
            @foreach ($career as $index => $step)
                @if ($index)
                    <line class="pay-line" x1="{{ $line->at($step['from']) }}%" x2="{{ $line->at($step['from']) }}%" y1="{{ $y($career[$index - 1]['salary']) }}%" y2="{{ $y($step['salary']) }}%" />
                @endif
                <line class="pay-line" x1="{{ $line->at($step['from']) }}%" x2="{{ $line->at($step['to']) }}%" y1="{{ $y($step['salary']) }}%" y2="{{ $y($step['salary']) }}%" />
            @endforeach
            @foreach ($career->where('promoted', true) as $step)
                <circle class="pay-dot" cx="{{ $line->at($step['from']) }}%" cy="{{ $y($step['salary']) }}%" r="5"><title>{{ $step['title'] }} from {{ \App\Support\Timeline::day($step['from']) }}</title></circle>
            @endforeach
        </svg>
        <div class="career__y" aria-hidden="true">
            @foreach ($pay->ticks() as $value)<span style="top:{{ $y($value) }}%">{{ $pay::short($value) }}</span>@endforeach
        </div>
        <div class="career__read" id="career-read" hidden><i id="career-dot"></i></div>
        <div class="career__tip" id="career-tip" hidden></div>
    </div>
    @foreach ([
        'Position' => $employee->titles->sortBy('from_date')->values()->map(fn ($row) => [$row->title, $row->from_date, $row->to_date]),
        'Department' => $employee->deptEmps->sortBy('from_date')->values()->map(fn ($row) => [$row->department->dept_name, $row->from_date, $row->to_date]),
    ] as $lane => $rows)
        <div class="lane" aria-hidden="true">
            <span class="lane__name">{{ $lane }}</span>
            <div class="lane__in">
                @foreach ($rows as $index => [$label, $from, $to])
                    <span class="lane__part {{ $lane === 'Position' ? 'lane__part--'.min(4, $index + 1) : '' }}" style="left:{{ $line->at($from) }}%;width:{{ round($line->at($to) - $line->at($from), 2) }}%" title="{{ $label }}"><span>{{ $label }}</span></span>
                @endforeach
            </div>
        </div>
    @endforeach
    <div class="career__x" aria-hidden="true">
        @foreach ($line->ticks(8) as $year)<span style="left:{{ $line->at($year.'-01-01') }}%">{{ $year }}</span>@endforeach
    </div>
    <p class="career__say" id="career-say" aria-live="polite"></p>
</div>
