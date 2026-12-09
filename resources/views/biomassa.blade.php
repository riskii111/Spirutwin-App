@extends('layouts.app')

@section('title', 'Prediksi Biomassa')
@section('subtitle', 'Model AI/ML memperkirakan pertumbuhan 3–7 hari ke depan')

@section('content')
    <div class="toolbar">@include('partials.pond-picker')</div>

    <div class="biomass-summary-grid">
        <section class="panel biomass-ring-card">
            <h2>⌁ Prediksi Biomassa</h2>
            <div class="biomass-ring"><div><strong>{{ $kolam->biomassa }}</strong><span>kg/m³</span></div></div>
            <p>Prediksi 3 hari ke depan</p>
            <b>{{ $target }} kg/m³</b>
            <small>Rekomendasi Panen</small>
            <strong class="date-panen">{{ $kolam->prediksi_panen }} lagi</strong>
            <a class="outline-btn" href="{{ route('analisis', ['kolam' => $kolam->kode]) }}">Lihat Analisis Lengkap</a>
        </section>

        <section class="panel summary-alerts">
            <div class="panel-title"><h2>♧ Notifikasi & Peringatan</h2><a href="{{ route('notifikasi') }}">Lihat Semua</a></div>
            <div class="mini-notice">✓ {{ $kolam->nama }} · Prediksi panen dalam {{ $kolam->prediksi_panen }} ke depan.</div>
            <div class="mini-notice">✓ {{ $kolam->isOptimal() ? 'Seluruh parameter berada dalam rentang ideal.' : count($kolam->problems()) . ' parameter perlu dipantau sebelum panen.' }}</div>
        </section>

        <section class="panel system-info">
            <h2>◉ Informasi Sistem</h2>
            <p><span>Perangkat</span><b>{{ $kolam->device_id }}</b></p>
            <p><span>Status Koneksi</span><b class="ok-text">Terhubung</b></p>
            <p><span>Mode</span><b>Otomatis</b></p>
            <p><span>Interval Update</span><b>8 detik (simulasi) / 5 menit (hardware)</b></p>
            <p><span>Terakhir Diperbarui</span><b>{{ $kolam->updated_at?->diffForHumans() }}</b></p>
        </section>

        <section class="panel weather-info">
            {{-- Diisi otomatis oleh JavaScript (app.js) dari Open-Meteo --}}
        </section>
    </div>
@endsection
