<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use App\Models\SensorReading;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $kolams = Kolam::orderBy('kode')->get();
        $readings = $this->filtered($request)->take(200)->get();

        return view('riwayat', compact('kolams', 'readings'));
    }

    /** Endpoint AJAX untuk filter tanpa reload halaman */
    public function filter(Request $request)
    {
        $readings = $this->filtered($request)->take(200)->get();

        return view('partials.riwayat-rows', compact('readings'))->render();
    }

    protected function filtered(Request $request)
    {
        $query = SensorReading::with('kolam')->orderByDesc('recorded_at');

        if ($kode = $request->query('kolam')) {
            if ($kode !== 'all') {
                $query->whereHas('kolam', fn ($q) => $q->where('kode', $kode));
            }
        }

        if ($start = $request->query('dari')) {
            $query->where('recorded_at', '>=', $start . ' 00:00:00');
        }

        if ($end = $request->query('sampai')) {
            $query->where('recorded_at', '<=', $end . ' 23:59:59');
        }

        return $query;
    }
}
