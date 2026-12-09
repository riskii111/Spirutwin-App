<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use App\Models\SensorReading;
use App\Support\TelegramAlertNotifier;
use Illuminate\Http\Request;

class SimulatorController extends Controller
{
    /** Skenario dasar nilai sensor. 'affects' = parameter yang DIUBAH skenario ini.
     *  Parameter lain di luar 'affects' TIDAK diubah (tetap pakai nilai kolam saat ini),
     *  supaya masalah bisa menumpuk kalau belum sempat ditangani. */
    public const SCENARIOS = [
        'normal' => [
            'label' => 'Kondisi Normal',
            'base' => ['ph' => 9.2, 'suhu' => 28.2, 'cahaya' => 2300, 'kekeruhan' => 13, 'tds' => 1350],
            'affects' => ['ph', 'suhu', 'cahaya', 'kekeruhan', 'tds'], // reset semua ke normal
        ],
        'suhu_tinggi' => [
            'label' => 'Suhu Tinggi',
            'base' => ['ph' => 9.4, 'suhu' => 31.6, 'cahaya' => 2300, 'kekeruhan' => 15, 'tds' => 1390],
            'affects' => ['suhu'],
        ],
        'suhu_rendah' => [
            'label' => 'Suhu Rendah',
            'base' => ['ph' => 9.1, 'suhu' => 18.5, 'cahaya' => 2300, 'kekeruhan' => 15, 'tds' => 1390],
            'affects' => ['suhu'],
        ],
        'hujan' => [
            'label' => 'Hujan',
            'base' => ['ph' => 8.7, 'suhu' => 25.2, 'cahaya' => 750, 'kekeruhan' => 22, 'tds' => 1310],
            'affects' => ['cahaya', 'kekeruhan'],
        ],
        'cahaya_rendah' => [
            'label' => 'Cahaya Rendah',
            'base' => ['ph' => 9.0, 'suhu' => 27.3, 'cahaya' => 680, 'kekeruhan' => 15, 'tds' => 1350],
            'affects' => ['cahaya'],
        ],
        'cahaya_tinggi' => [
            'label' => 'Cahaya Tinggi',
            'base' => ['ph' => 9.0, 'suhu' => 27.3, 'cahaya' => 3650, 'kekeruhan' => 15, 'tds' => 1350],
            'affects' => ['cahaya'],
        ],
        'ph_rendah' => [
            'label' => 'pH Rendah',
            'base' => ['ph' => 7.35, 'suhu' => 28.0, 'cahaya' => 2200, 'kekeruhan' => 14, 'tds' => 1350],
            'affects' => ['ph'],
        ],
        'ph_tinggi' => [
            'label' => 'pH Tinggi',
            'base' => ['ph' => 11.55, 'suhu' => 28.2, 'cahaya' => 2300, 'kekeruhan' => 14, 'tds' => 1360],
            'affects' => ['ph'],
        ],
        'kualitas_air_menurun' => [
            'label' => 'Kualitas Air Menurun',
            'base' => ['ph' => 8.5, 'suhu' => 29.1, 'cahaya' => 1800, 'kekeruhan' => 34, 'tds' => 1680],
            'affects' => ['kekeruhan', 'tds'],
        ],
    ];

    public function index()
    {
        $kolams = Kolam::orderBy('kode')->get();
        $recentLogs = SensorReading::with('kolam')->where('sumber', 'simulator')
            ->orderByDesc('recorded_at')->take(8)->get();

        return view('simulator', ['kolams' => $kolams, 'scenarios' => self::SCENARIOS, 'recentLogs' => $recentLogs]);
    }

    /** AJAX: kirim satu sampel sensor virtual dan simpan ke database */
    public function send(Request $request)
    {
        $data = $request->validate([
            'kolam' => 'required|string|exists:kolams,kode',
            'scenario' => 'required|string|in:' . implode(',', array_keys(self::SCENARIOS)),
        ]);

        $kolam = Kolam::where('kode', $data['kolam'])->firstOrFail();
        $config = self::SCENARIOS[$data['scenario']];
        $base = $config['base'];
        $affects = $config['affects'];

        $jitter = fn ($v, $span, $prec = 1) => round($v + (mt_rand(-1000, 1000) / 1000) * $span, $prec);

        $spans = ['ph' => 0.22, 'suhu' => 0.35, 'cahaya' => 120, 'kekeruhan' => 1.4, 'tds' => 25];
        $precs = ['ph' => 2, 'suhu' => 1, 'cahaya' => 0, 'kekeruhan' => 1, 'tds' => 0];

        $sample = [];
        foreach (['ph', 'suhu', 'cahaya', 'kekeruhan', 'tds'] as $key) {
            if (in_array($key, $affects)) {
                // Parameter yang jadi fokus skenario ini -> update sesuai base value skenario
                $sample[$key] = max(0, $jitter($base[$key], $spans[$key], $precs[$key]));
            } else {
                // Parameter LAIN -> biarkan tetap di nilai kolam saat ini (tidak direset)
                $sample[$key] = $kolam->{$key};
            }
        }

        $reading = SensorReading::create([
            'kolam_id' => $kolam->id,
            'ph' => $sample['ph'],
            'suhu' => $sample['suhu'],
            'cahaya' => $sample['cahaya'],
            'kekeruhan' => $sample['kekeruhan'],
            'tds' => $sample['tds'],
            'biomassa' => $kolam->biomassa,
            'sumber' => 'simulator',
            'recorded_at' => now(),
        ]);

        $kolam->update([
            'ph' => $sample['ph'],
            'suhu' => $sample['suhu'],
            'cahaya' => $sample['cahaya'],
            'kekeruhan' => $sample['kekeruhan'],
            'tds' => $sample['tds'],
        ]);

        TelegramAlertNotifier::checkAndNotify($kolam->fresh());

        return response()->json([
            'status' => 'SUCCESS',
            'sent_at' => $reading->recorded_at->timezone('Asia/Jakarta')->format('H:i') . ' WIB',
            'kolam' => $kolam->nama,
            'reading' => $sample,
            'kolam_status' => $kolam->fresh()->status(),
        ]);
    }
}