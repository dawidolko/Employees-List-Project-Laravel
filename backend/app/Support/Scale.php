<?php

namespace App\Support;

/** The pay axis: round numbers around the lowest and the highest value, and the place of a value between them in percent. */
class Scale
{
    public readonly int $low;

    public readonly int $high;

    private readonly int $step;

    public function __construct(int $lowest, int $highest, int $ticks = 5)
    {
        $size = max(1, $highest - $lowest) / $ticks;
        $unit = 10 ** (int) floor(log10($size));
        $this->step = max(1, (int) (collect([1, 2, 2.5, 5, 10])->first(fn ($part) => $part * $unit >= $size) * $unit));
        $this->low = (int) floor($lowest / $this->step) * $this->step;
        $this->high = max($this->low + $this->step, (int) ceil($highest / $this->step) * $this->step);
    }

    public function at(int $value): float
    {
        return round(100 * ($value - $this->low) / ($this->high - $this->low), 2);
    }

    public function ticks(): array
    {
        return range($this->low, $this->high, $this->step);
    }

    /** "60k", for the names under an axis. */
    public static function short(int $value): string
    {
        return abs($value) < 1000 ? (string) $value : round($value / 1000, 1).'k';
    }
}
