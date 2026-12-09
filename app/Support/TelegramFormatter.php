<?php

namespace App\Support;

use App\Models\Kolam;
use Illuminate\Support\Collection;

class TelegramFormatter
{
    protected const LABELS = [
        'ph' => ['pH Air', '🧪', ''],
        'suhu' => ['Suhu', '🌡️', '°C'],
        'cahaya' => ['Cahaya', '💡', ' lux'],
        'kekeruhan' => ['Kekeruhan', '🌫️', ' NTU'],
        'tds' => ['Nutrisi (TDS)', '🔬', ' ppm'],
    ];

    /** Skor 0-100: 100 di titik tengah rentang ideal, menurun linear ke tepi, dan ke bawah 0 kalau di luar rentang. */
    public static function paramScore(string $key, float $value): int
    {
        [$min, $max] = Kolam::RANGES[$key];
        $mid = ($min + $max) / 2;
        $halfRange = ($max - $min) / 2;
        $distance = abs($value - $mid);
        $score = 100 - ($distance / $halfRange) * 100;

        return (int) max(0, min(100, round($score)));
    }

    protected static function bar(int $score): string
    {
        $filled = (int) round($score / 10);
        return str_repeat('█', $filled) . str_repeat('░', 10 - $filled) . " {$score}%";
    }

    protected static function saran(string $key, float $value): ?string
    {
        [$min, $max] = Kolam::RANGES[$key];

        return match (true) {
            $key === 'ph' && $value < $min => 'Tambahkan sedikit NaHCO₃ untuk menaikkan pH ke rentang ideal.',
            $key === 'ph' && $value > $max => 'Tambahkan air baru / kurangi dosis nutrisi untuk menurunkan pH.',
            $key === 'suhu' && $value > $max => 'Segera beri naungan, tambah aerasi, dan pertimbangkan pendingin.',
            $key === 'suhu' && $value < $min => 'Pindahkan ke area lebih hangat / kurangi aerasi berlebih.',
            $key === 'cahaya' && $value < $min => 'Tambah pencahayaan buatan, fotosintesis kurang optimal.',
            $key === 'cahaya' && $value > $max => 'Beri naungan/shading, cahaya berlebih dapat merusak sel.',
            $key === 'kekeruhan' && $value > $max => 'Saring air atau lakukan penggantian sebagian air kolam.',
            $key === 'tds' && $value < $min => 'Tambah dosis nutrisi, konsentrasi terlalu encer.',
            $key === 'tds' && $value > $max => 'Encerkan dengan air baru, konsentrasi nutrisi berlebih.',
            default => null,
        };
    }

    /** Kartu laporan kesehatan lengkap untuk satu kolam (dipakai untuk /status, /kolam, dan notifikasi peringatan) */
    public static function laporanKesehatan(Kolam $k): string
    {
        $scores = [];
        foreach (self::LABELS as $key => $_) {
            $scores[$key] = self::paramScore($key, (float) $k->{$key});
        }
        $overall = (int) round(array_sum($scores) / count($scores));

        $healthLabel = match (true) {
            $overall >= 85 => 'SANGAT BAIK',
            $overall >= 70 => 'BAIK',
            $overall >= 50 => 'CUKUP BAIK',
            $overall >= 30 => 'PERLU PERHATIAN',
            default => 'KRITIS',
        };
        $healthIcon = $overall >= 70 ? '🟢' : ($overall >= 50 ? '🟡' : '🔴');

        $lines = [];
        $lines[] = "{$healthIcon} <b>LAPORAN KESEHATAN — {$k->nama}</b> ({$k->kode})";
        $lines[] = "━━━━━━━━━━━━━━━━━━━";
        $lines[] = "📊 Skor Kesehatan: <b>{$overall}%</b>";
        $lines[] = "Status: <b>{$healthLabel}</b>";
        $lines[] = "";
        $lines[] = "📡 <b>DATA SENSOR</b>";
        foreach (self::LABELS as $key => [$label, $icon, $unit]) {
            $lines[] = "{$icon} {$label} : <b>{$k->{$key}}{$unit}</b>";
        }
        $lines[] = "";
        $lines[] = "📈 <b>SKOR PER PARAMETER</b>";
        foreach (self::LABELS as $key => [$label, $icon, $unit]) {
            $lines[] = "{$icon} " . str_pad($label, 13) . ": " . self::bar($scores[$key]);
        }

        $warnings = [];
        $saran = [];
        foreach (self::LABELS as $key => [$label, $icon, $unit]) {
            $value = (float) $k->{$key};
            if ($k->statusParameter($key) === 'PERHATIAN') {
                $arah = $value < Kolam::RANGES[$key][0] ? 'terlalu rendah' : 'terlalu tinggi';
                $warnings[] = "⚠️ {$label} {$arah} ({$value}{$unit})";
                if ($tip = self::saran($key, $value)) {
                    $saran[] = "• {$tip}";
                }
            }
        }

        if ($warnings) {
            $lines[] = "";
            $lines[] = "🚨 <b>MASALAH TERDETEKSI</b>";
            array_push($lines, ...$warnings);
            if ($saran) {
                $lines[] = "";
                $lines[] = "💡 <b>SARAN PENANGANAN</b>";
                array_push($lines, ...$saran);
            }
        } else {
            $lines[] = "";
            $lines[] = "✅ Semua parameter dalam kondisi ideal.";
        }

        $lines[] = "";
        $lines[] = "🌱 Biomassa: <b>{$k->biomassa} kg/m³</b> · 📅 Prediksi Panen: <b>{$k->prediksi_panen}</b>";
        $lines[] = "";
        $lines[] = "<i>🕐 " . now()->format('H:i') . " — SPIRUTWIN Bot</i>";

        return implode("\n", $lines);
    }

    /** Ringkas beberapa kolam sekaligus jadi satu pesan (dipakai kalau user pegang >1 kolam) */
    public static function laporanBanyakKolam(Collection $kolams): string
    {
        return $kolams->map(fn (Kolam $k) => self::laporanKesehatan($k))
            ->implode("\n\n──────────────────\n\n");
    }
}
