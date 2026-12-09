<?php

namespace Database\Seeders;

use App\Models\Kolam;
use App\Models\SensorReading;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class KolamSeeder extends Seeder
{
    public function run(): void
    {
        $ponds = [
            [
                'kode' => 'K01', 'nama' => 'Kolam 01', 'device_id' => 'ESP32-01',
                'harvest' => '2–3 hari', 'pred' => [1.45, 1.49, 1.53, 1.58, 1.62],
                'history' => [
                    'ph' => [9.02, 9.08, 9.14, 9.10, 9.18, 9.16, 9.21],
                    'suhu' => [27.5, 27.9, 28.1, 27.8, 28.3, 28.0, 28.4],
                    'cahaya' => [2100, 2180, 2260, 2190, 2300, 2220, 2240],
                ],
                'turb' => 12.4, 'tds' => 1350, 'bio' => 1.42,
            ],
            [
                'kode' => 'K02', 'nama' => 'Kolam 02', 'device_id' => 'ESP32-02',
                'harvest' => '4–5 hari', 'pred' => [1.12, 1.15, 1.19, 1.23, 1.27],
                'history' => [
                    'ph' => [8.10, 8.00, 7.90, 7.70, 7.60, 7.48, 7.62],
                    'suhu' => [29.2, 30.1, 30.8, 31.2, 31.4, 31.8, 31.6],
                    'cahaya' => [1200, 1050, 920, 850, 800, 780, 820],
                ],
                'turb' => 28.6, 'tds' => 1520, 'bio' => 1.08,
            ],
            [
                'kode' => 'K03', 'nama' => 'Kolam 03', 'device_id' => 'ESP32-03',
                'harvest' => '3 hari', 'pred' => [1.40, 1.44, 1.48, 1.52, 1.56],
                'history' => [
                    'ph' => [8.92, 9.01, 9.08, 9.00, 9.12, 9.03, 9.05],
                    'suhu' => [27.1, 27.4, 27.8, 27.5, 27.7, 27.4, 27.6],
                    'cahaya' => [2700, 2760, 2810, 2740, 2890, 2840, 2860],
                ],
                'turb' => 11.6, 'tds' => 1330, 'bio' => 1.36,
            ],
            [
                'kode' => 'K04', 'nama' => 'Kolam 04', 'device_id' => 'ESP32-04',
                'harvest' => '4 hari', 'pred' => [1.15, 1.19, 1.23, 1.27, 1.31],
                'history' => [
                    'ph' => [8.52, 8.61, 8.68, 8.72, 8.79, 8.70, 8.74],
                    'suhu' => [26.3, 26.7, 26.5, 27.0, 27.2, 26.8, 26.9],
                    'cahaya' => [1880, 1930, 1960, 2010, 1990, 1950, 1980],
                ],
                'turb' => 15.1, 'tds' => 1520, 'bio' => 1.11,
            ],
        ];

        // Hari terakhir riwayat = hari ini, mundur 6 hari ke belakang (7 titik data)
        $today = Carbon::now('Asia/Jakarta')->setTime(10, 30);

        foreach ($ponds as $data) {
            $kolam = Kolam::updateOrCreate(
                ['kode' => $data['kode']],
                [
                    'nama' => $data['nama'],
                    'device_id' => $data['device_id'],
                    'ph' => end($data['history']['ph']),
                    'suhu' => end($data['history']['suhu']),
                    'cahaya' => end($data['history']['cahaya']),
                    'kekeruhan' => $data['turb'],
                    'tds' => $data['tds'],
                    'biomassa' => $data['bio'],
                    'prediksi_panen' => $data['harvest'],
                    'prediksi_biomassa' => $data['pred'],
                ]
            );

            $kolam->sensorReadings()->delete();

            foreach ($data['history']['ph'] as $i => $ph) {
                $daysAgo = 6 - $i;
                SensorReading::create([
                    'kolam_id' => $kolam->id,
                    'ph' => $ph,
                    'suhu' => $data['history']['suhu'][$i],
                    'cahaya' => $data['history']['cahaya'][$i],
                    'kekeruhan' => round($data['turb'] + $daysAgo * 0.45, 1),
                    'tds' => round($data['tds'] + $daysAgo * 4),
                    'biomassa' => round($data['bio'] - $daysAgo * 0.035, 2),
                    'sumber' => 'seed',
                    'recorded_at' => $today->copy()->subDays($daysAgo),
                ]);
            }
        }
    }
}
