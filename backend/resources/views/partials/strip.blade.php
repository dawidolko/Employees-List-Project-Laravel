{{-- One career on the shared time axis: a bar for every position, darker with each promotion, grey for somebody who has left. --}}
@php $titles = $employee->titles->sortBy('from_date')->values(); @endphp
<svg class="strip @unless ($employee->is_current) strip--left @endunless" width="100%" height="100%" aria-hidden="true">
    @foreach ($line->ticks() as $year)
        <line class="grid" x1="{{ $line->at($year.'-01-01') }}%" x2="{{ $line->at($year.'-01-01') }}%" y1="0" y2="100%" />
    @endforeach
    @foreach ($titles as $index => $title)
        @php [$from, $to] = [$line->at($title->from_date), $line->at($title->to_date)]; @endphp
        <rect class="step step--{{ min(4, $index + 1) }}" x="{{ $from }}%" width="{{ max(.6, $to - $from) }}%" y="50%" height="12" transform="translate(0 -6)"><title>{{ $title->title }}, {{ substr($title->from_date, 0, 4) }} to {{ $title->to_date === \App\Models\Employee::STILL ? 'now' : substr($title->to_date, 0, 4) }}</title></rect>
    @endforeach
</svg>
