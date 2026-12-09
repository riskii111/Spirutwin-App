<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use App\Models\TelegramSubscriber;
use Illuminate\Http\Request;

class DataPetaniController extends Controller
{
    public function index()
    {
        $kolams = Kolam::orderBy('kode')->get();
        $subscribers = TelegramSubscriber::with('kolam')
            ->orderByDesc('is_active')
            ->orderByDesc('updated_at')
            ->get();

        $stats = [
            'total' => $subscribers->count(),
            'aktif' => $subscribers->where('is_active', true)->count(),
            'berhenti' => $subscribers->where('is_active', false)->count(),
            'kolam_tertugas' => $subscribers->pluck('kolam_id')->filter()->unique()->count(),
            'total_kolam' => $kolams->count(),
        ];

        return view('data-petani', compact('kolams', 'subscribers', 'stats'));
    }

    /** Ubah kolam yang dipegang satu petani (1 petani = 1 kolam) */
    public function assignKolam(Request $request, TelegramSubscriber $subscriber)
    {
        $request->validate([
            'kolam_id' => 'nullable|exists:kolams,id',
        ]);

        $subscriber->update(['kolam_id' => $request->input('kolam_id')]);

        return back()->with('status', "Kolam untuk {$subscriber->first_name} berhasil diperbarui.");
    }
}
