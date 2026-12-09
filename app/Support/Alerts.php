<?php

namespace App\Support;

use App\Models\Kolam;
use Illuminate\Support\Collection;

class Alerts
{
    protected const LABELS = ['ph' => 'pH', 'suhu' => 'Suhu', 'cahaya' => 'Cahaya', 'kekeruhan' => 'Kekeruhan', 'tds' => 'TDS'];
    protected const UNITS = ['ph' => '', 'suhu' => '°C', 'cahaya' => ' lux', 'kekeruhan' => ' NTU', 'tds' => ' ppm'];
    protected const ACTIONS = [
        'ph' => 'Periksa kondisi media kultur dan lakukan penyesuaian pH secara bertahap. Pantau kembali hingga pH berada pada rentang ideal 8–11.',
        'suhu' => 'Periksa kondisi lingkungan kolam dan lakukan pengendalian suhu. Pantau kembali hingga suhu berada pada rentang ideal 20–30°C.',
        'cahaya' => 'Periksa kondisi pencahayaan kolam dan upayakan intensitas cahaya yang sesuai.',
        'kekeruhan' => 'Periksa aerasi, endapan, dan indikasi kontaminasi. Lakukan penyaringan atau penggantian media secara bertahap, lalu pantau kekeruhan kembali.',
        'tds' => 'Periksa konsentrasi nutrisi/media. Encerkan atau ganti sebagian media secara bertahap, lalu ukur TDS kembali.',
    ];

    /**
     * Kumpulan alert aktif dari semua kolam, terbaru di atas.
     * @return Collection<int, array{kolam: Kolam, key: string, message: string, value: string, ideal: string, action: string, timestamp: \Illuminate\Support\Carbon}>
     */
    public static function all(Collection $kolams): Collection
    {
        $alerts = collect();

        foreach ($kolams as $kolam) {
            foreach ($kolam->problems() as $key) {
                $alerts->push(self::build($kolam, $key));
            }
        }

        return $alerts->sortByDesc(fn ($a) => $a['timestamp'])->values();
    }

    public static function build(Kolam $kolam, string $key): array
    {
        [$min, $max] = Kolam::RANGES[$key];
        $value = $kolam->{$key};
        $above = $value > $max;
        $unit = self::UNITS[$key];
        $formatted = in_array($key, ['cahaya', 'tds']) ? number_format($value, 0, ',', '.') : $value;
        $idealMin = in_array($key, ['cahaya', 'tds']) ? number_format($min, 0, ',', '.') : $min;
        $idealMax = in_array($key, ['cahaya', 'tds']) ? number_format($max, 0, ',', '.') : $max;

        return [
            'kolam' => $kolam,
            'key' => $key,
            'message' => self::LABELS[$key] . ' ' . ($above ? 'melebihi' : 'berada di bawah') . ' rentang ideal.',
            'value' => $formatted . $unit,
            'ideal' => "{$idealMin}–{$idealMax}{$unit}",
            'action' => self::ACTIONS[$key],
            'timestamp' => $kolam->updated_at ?? now(),
        ];
    }
}
