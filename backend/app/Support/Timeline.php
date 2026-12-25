<?php

namespace App\Support;

use App\Models\Employee;
use Illuminate\Support\Carbon;

/**
 * The time axis under every career: it turns a day into a place between the
 * first of January of two years, in percent of the width, so a drawing fits any
 * screen without a script.
 */
class Timeline
{
    private readonly int $start;

    private readonly int $length;

    public function __construct(public readonly int $first, public readonly int $last)
    {
        $this->start = (int) strtotime($first.'-01-01 UTC');
        $this->length = max(1, (int) strtotime($last.'-01-01 UTC') - $this->start);
    }

    /** A period that still lasts ends at the right edge. */
    public function at(?string $day): float
    {
        if ($day === null || $day === Employee::STILL) {
            return 100;
        }

        return round(min(100, max(0, 100 * (strtotime($day.' UTC') - $this->start) / $this->length)), 2);
    }

    /** The years to write under the axis, at most about $most of them. */
    public function ticks(int $most = 6): array
    {
        $years = $this->last - $this->first;
        $step = collect([1, 2, 5, 10, 20])->first(fn (int $step) => $years / $step <= $most, 50);

        return array_values(array_filter(range($this->first, $this->last), fn (int $year) => $year % $step === 0 || $step === 1));
    }

    public static function day(string $day): string
    {
        return Carbon::parse($day)->format('j M Y');
    }
}
