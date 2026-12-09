<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kolam;
use App\Models\SensorReading;
use App\Support\Alerts;
use Illuminate\Support\Carbon;

class RealtimeController extends Controller
{
    /**
     * Dipanggil berkala oleh dashboard/monitoring/twin (polling, default tiap 8 detik).
     * Setiap kolam yang datanya "basi" (>8 detik) akan digeser sedikit nilainya
     * (mensimulasikan pembacaan ESP32 baru) lalu ditulis ke database, sehingga
     * data yang ditampilkan benar-benar berasal dari MySQL, bukan hanya di browser.
     */
    public function latest()
    {
        $kolams = Kolam::orderBy('kode')->get();

        foreach ($kolams as $kolam) {
            if (!$kolam->updated_at || $kolam->updated_at->lt(Carbon::now()->subSeconds(8))) {
                $this->drift($kolam);
            }
        }

        $kolams = $kolams->fresh();
        $alerts = Alerts::all($kolams);

        return response()->json([
            'server_time' => Carbon::now('Asia/Jakarta')->format('H:i:s') . ' WIB',
            'server_date' => Carbon::now('Asia/Jakarta')->translatedFormat('d M Y'),
            'alerts_count' => $alerts->count(),
            'kolams' => $kolams->map(fn (Kolam $k) => [
                'kode' => $k->kode,
                'nama' => $k->nama,
                'ph' => $k->ph,
                'suhu' => $k->suhu,
                'cahaya' => $k->cahaya,
                'kekeruhan' => $k->kekeruhan,
                'tds' => $k->tds,
                'biomassa' => $k->biomassa,
                'status' => $k->status(),
                'prediksi_panen' => $k->prediksi_panen,
            ]),
        ]);
    }

    protected function drift(Kolam $kolam): void
    {
        $jitter = fn ($v, $span, $prec = 1) => round($v + (mt_rand(-1000, 1000) / 1000) * $span, $prec);

        $values = [
            'ph' => $jitter($kolam->ph, 0.04, 2),
            'suhu' => $jitter($kolam->suhu, 0.15, 1),
            'cahaya' => max(0, $jitter($kolam->cahaya, 25, 0)),
            'kekeruhan' => max(0, $jitter($kolam->kekeruhan, 0.4, 1)),
            'tds' => max(0, $jitter($kolam->tds, 5, 0)),
            'biomassa' => max(0, round($kolam->biomassa + mt_rand(0, 40) / 10000, 3)),
        ];

        SensorReading::create(array_merge($values, [
            'kolam_id' => $kolam->id,
            'sumber' => 'sensor',
            'recorded_at' => now(),
        ]));

        $kolam->update($values);
    }
}
