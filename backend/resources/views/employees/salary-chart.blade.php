{{-- The salaries of one employee as a line, drawn on the server: no script and no other service sees the numbers. --}}
@php
    $points = $employee->salaries->sortBy('from_date')->values();
    $low = floor($points->min('salary') / 10000) * 10000;
    $high = max($low + 10000, ceil($points->max('salary') / 10000) * 10000);
    $step = ($high - $low) / 5;
    $x = fn (int $index) => round(70 + $index * 700 / max(1, $points->count() - 1), 1);
    $y = fn ($salary) => round(260 - ($salary - $low) * 220 / ($high - $low), 1);
    $every = (int) ceil($points->count() / 8);
@endphp
<div class="table-responsive">
    <svg class="salary-chart" viewBox="0 0 800 300" role="img" aria-label="Line chart: the salary goes from {{ $points->first()->salary }} in {{ substr($points->first()->from_date, 0, 4) }} to {{ $points->last()->salary }} in {{ substr($points->last()->from_date, 0, 4) }}. The same numbers are in the salary history table.">
        <g stroke="#ddd">
            @foreach (range(0, 5) as $line)
                <line x1="70" x2="770" y1="{{ $y($low + $line * $step) }}" y2="{{ $y($low + $line * $step) }}" />
            @endforeach
        </g>
        <g fill="#555" font-size="13">
            @foreach (range(0, 5) as $line)
                <text x="62" y="{{ $y($low + $line * $step) + 4 }}" text-anchor="end">{{ (int) ($low + $line * $step) }}</text>
            @endforeach
            @foreach ($points as $index => $point)
                @if ($index % $every === 0)
                    <text x="{{ $x($index) }}" y="284" text-anchor="middle">{{ substr($point->from_date, 0, 4) }}</text>
                @endif
            @endforeach
        </g>
        <polyline fill="none" stroke="blue" stroke-width="3" points="{{ $points->map(fn ($point, $index) => $x($index).','.$y($point->salary))->implode(' ') }}" />
        <g fill="blue">
            @foreach ($points as $index => $point)
                <circle cx="{{ $x($index) }}" cy="{{ $y($point->salary) }}" r="4"><title>{{ $point->from_date }}: {{ $point->salary }}</title></circle>
            @endforeach
        </g>
    </svg>
</div>
