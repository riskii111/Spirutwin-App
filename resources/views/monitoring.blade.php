@extends('layouts.app')

@section('title', 'Monitoring Real-time')
@section('subtitle', 'Sensor IoT membaca kondisi kolam otomatis, tersinkron via database')

@section('content')
    <div class="toolbar">
        @include('partials.pond-picker')
        <span class="last-update">● Data terakhir: <b>{{ $kolam->updated_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB</b> · Pembaruan otomatis tiap 8 detik</span>
    </div>

    <div class="page-intro compact">
        <span class="eyebrow">LIVE SENSOR</span>
        <h1>{{ $kolam->nama }} · <span class="badge {{ $kolam->isOptimal() ? 'good' : 'warn' }}" data-live-kolam="{{ $kolam->kode }}" data-live-field="status">● {{ $kolam->status() }}</span></h1>
        <p>{{ $kolam->device_id }} mengirim data ke cloud melalui WiFi/MQTT, tersimpan langsung ke database MySQL.</p>
    </div>

    @include('partials.sensor-grid', ['kolam' => $kolam])

    <section class="panel data-flow">
        <h2>Alur data SPIRUTWIN</h2>
        <p>Sensor → ESP32 → WiFi/MQTT → Laravel API (/api/realtime) → MySQL → Dashboard & Telegram Bot</p>
    </section>
@endsection
