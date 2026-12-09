<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Kolam;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

trait SelectsKolam
{
    /** Ambil kolam terpilih dari query ?kolam=K01, default kolam pertama */
    protected function selectedKolam(Request $request, Collection $kolams): Kolam
    {
        $kode = $request->query('kolam');
        return $kolams->firstWhere('kode', $kode) ?? $kolams->first();
    }
}
