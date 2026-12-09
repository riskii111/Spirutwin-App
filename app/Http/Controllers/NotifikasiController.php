<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use App\Support\Alerts;

class NotifikasiController extends Controller
{
    public function index()
    {
        $kolams = Kolam::orderBy('kode')->get();
        $alerts = Alerts::all($kolams);

        return view('notifikasi', compact('kolams', 'alerts'));
    }
}
