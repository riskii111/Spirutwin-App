<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SelectsKolam;
use App\Models\Kolam;
use Illuminate\Http\Request;

class TwinController extends Controller
{
    use SelectsKolam;

    public function index(Request $request)
    {
        $kolams = Kolam::orderBy('kode')->get();
        $kolam = $this->selectedKolam($request, $kolams);

        $deviationCount = count($kolam->problems());
        $visualState = $deviationCount > 1 ? 'danger' : ($deviationCount ? 'attention' : 'optimal');

        return view('twin', compact('kolams', 'kolam', 'visualState', 'deviationCount'));
    }
}
