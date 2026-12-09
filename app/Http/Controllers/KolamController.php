<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use Illuminate\Http\Request;

class KolamController extends Controller
{
    public function index()
    {
        $kolams = Kolam::orderBy('kode')->get();
        return view('kolam.index', compact('kolams'));
    }

    public function show(string $kode)
    {
        $kolam = Kolam::where('kode', $kode)->firstOrFail();
        $kolams = Kolam::orderBy('kode')->get();
        return view('kolam.detail', compact('kolam', 'kolams'));
    }

    /** Tambah kolam baru dari halaman Semua Kolam */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:10|unique:kolams,kode',
            'nama' => 'required|string|max:255',
            'device_id' => 'required|string|max:255',
        ]);

        Kolam::create($data);

        return back()->with('status', "Kolam \"{$data['nama']}\" berhasil ditambahkan.");
    }
}
