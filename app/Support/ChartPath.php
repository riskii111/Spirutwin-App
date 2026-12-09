<?php

namespace App\Support;

class ChartPath
{
    /** Bangun path SVG <path d="..."> dari deret nilai, dinormalisasi ke kanvas w x h */
    public static function build(array $values, int $w = 520, int $h = 100): string
    {
        $count = count($values);
        if ($count === 0) {
            return '';
        }
        if ($count === 1) {
            $values[] = $values[0];
            $count = 2;
        }

        $min = min($values);
        $max = max($values);
        $pad = max(($max - $min) * 0.15, 1);
        $lo = $min - $pad;
        $hi = $max + $pad;

        $points = [];
        foreach (array_values($values) as $i => $v) {
            $x = ($i / ($count - 1)) * $w;
            $y = $h - (($v - $lo) / ($hi - $lo)) * $h;
            $points[] = ($i === 0 ? 'M' : 'L') . round($x, 1) . ',' . round($y, 1);
        }

        return implode(' ', $points);
    }
}
