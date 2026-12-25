{{-- The pay of one department: a thin line from the lowest to the highest, a thick bar for the middle half and a mark at the median. $mine adds one person. --}}
<svg class="spread" width="100%" height="28" aria-hidden="true">
    @foreach ($scale->ticks() as $value)
        <line class="grid" x1="{{ $scale->at($value) }}%" x2="{{ $scale->at($value) }}%" y1="0" y2="100%" />
    @endforeach
    <line class="spread__all" x1="{{ $scale->at($pay['lowest']) }}%" x2="{{ $scale->at($pay['highest']) }}%" y1="14" y2="14" />
    <rect class="spread__half" x="{{ $scale->at($pay['quarter']) }}%" width="{{ round($scale->at($pay['upper']) - $scale->at($pay['quarter']), 2) }}%" y="8" height="12" />
    <line class="spread__middle" x1="{{ $scale->at($pay['middle']) }}%" x2="{{ $scale->at($pay['middle']) }}%" y1="5" y2="23" />
    @isset($mine)
        <circle class="spread__mine" cx="{{ $scale->at($mine) }}%" cy="14" r="7" />
    @endisset
</svg>
