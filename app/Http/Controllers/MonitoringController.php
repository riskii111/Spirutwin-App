<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SelectsKolam;
use App\Models\Kolam;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    use SelectsKolam;

    public function index(Request $request)
    {
        $kolams = Kolam::orderBy('kode')->get();
        $kolam = $this->selectedKolam($request, $kolams);

        return view('monitoring', compact('kolams', 'kolam'));
    }
}
