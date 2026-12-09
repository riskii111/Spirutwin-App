<?php

use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\BiomassaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataPetaniController;
use App\Http\Controllers\KolamController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\SimulatorController;
use App\Http\Controllers\TwinController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/kolam', [KolamController::class, 'index'])->name('kolam.index');
Route::post('/kolam', [KolamController::class, 'store'])->name('kolam.store');
Route::get('/kolam/{kode}', [KolamController::class, 'show'])->name('kolam.show');

Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring');
Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis');
Route::get('/biomassa', [BiomassaController::class, 'index'])->name('biomassa');
Route::get('/twin', [TwinController::class, 'index'])->name('twin');

Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
Route::get('/riwayat/filter', [RiwayatController::class, 'filter'])->name('riwayat.filter');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');

Route::get('/data-petani', [DataPetaniController::class, 'index'])->name('data-petani');
Route::post('/data-petani/{subscriber}/assign', [DataPetaniController::class, 'assignKolam'])->name('data-petani.assign');

Route::get('/simulator', [SimulatorController::class, 'index'])->name('simulator');
Route::post('/simulator/send', [SimulatorController::class, 'send'])->name('simulator.send');
