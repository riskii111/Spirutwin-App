<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SelectsKolam;
use App\Models\Kolam;
use Illuminate\Http\Request;

class AnalisisController extends Controller
{
    use SelectsKolam;

    public function index(Request $request)
    {
        $kolams = Kolam::orderBy('kode')->get();
        $kolam = $this->selectedKolam($request, $kolams);

        $range = $request->query('range', '7 Hari');
        $limit = match ($range) {
            '24 Jam' => 2,
            '30 Hari' => 30,
            default => 7,
        };

        $readings = $kolam->sensorReadings()->orderBy('recorded_at')->get()->take(-$limit)->values();

        $charts = [
            'ph' => ['label' => 'pH', 'color' => 'green', 'ideal' => '8.00 – 11.00', 'unit' => ''],
            'suhu' => ['label' => 'Suhu Air (°C)', 'color' => 'red', 'ideal' => '20 – 30 °C', 'unit' => '°C'],
            'cahaya' => ['label' => 'Cahaya (lux)', 'color' => 'yellow', 'ideal' => '1.000 – 3.500 lux', 'unit' => ' lux'],
            'kekeruhan' => ['label' => 'Kekeruhan (NTU)', 'color' => 'blue', 'ideal' => 'Perlu pemantauan', 'unit' => ' NTU'],
            'tds' => ['label' => 'TDS (ppm)', 'color' => 'purple', 'ideal' => 'Monitoring media', 'unit' => ' ppm'],
            'biomassa' => ['label' => 'Biomassa (kg/m³)', 'color' => 'green', 'ideal' => 'Prediksi pertumbuhan', 'unit' => ' kg/m³'],
        ];

        return view('analisis', compact('kolams', 'kolam', 'readings', 'charts', 'range'));
    }
}
