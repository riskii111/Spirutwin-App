<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use App\Support\Alerts;

class DashboardController extends Controller
{
    public function index()
    {
        $kolams = Kolam::orderBy('kode')->get();

        $good = $kolams->filter->isOptimal()->count();
        $attention = $kolams->count() - $good;
        $avgBiomassa = round($kolams->avg('biomassa'), 2);
        $alerts = Alerts::all($kolams);

        // Kolam dengan estimasi panen paling cepat (asumsi string "2-3 hari" dst, ambil angka terkecil)
        $nearest = $kolams->sortBy(function ($k) {
            preg_match('/\d+/', $k->prediksi_panen ?? '99', $m);
            return (int) ($m[0] ?? 99);
        })->first();

        return view('dashboard', compact('kolams', 'good', 'attention', 'avgBiomassa', 'alerts', 'nearest'));
    }
}
