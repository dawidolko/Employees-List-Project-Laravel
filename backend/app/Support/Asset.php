<?php

namespace App\Support;

/** The address of a public file with the time of its last change, because the web server lets browsers keep it for a week. */
class Asset
{
    public static function url(string $path): string
    {
        return asset($path).'?v='.(@filemtime(public_path($path)) ?: 0);
    }
}
