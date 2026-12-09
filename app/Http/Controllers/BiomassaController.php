<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SelectsKolam;
use App\Models\Kolam;
use Illuminate\Http\Request;

class BiomassaController extends Controller
{
    use SelectsKolam;

    public function index(Request $request)
    {
        $kolams = Kolam::orderBy('kode')->get();
        $kolam = $this->selectedKolam($request, $kolams);
        $target = $kolam->prediksi_biomassa[2] ?? $kolam->biomassa;

        return view('biomassa', compact('kolams', 'kolam', 'target'));
    }
}
