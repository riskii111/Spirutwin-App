@extends('layouts.app')

@section('title', 'Digital Twin')
@section('subtitle', 'Visualisasi kondisi kolam secara virtual')

@php
    $statusText = $visualState === 'optimal' ? 'OPTIMAL' : ($visualState === 'attention' ? 'PERHATIAN' : 'BAHAYA');
    $statusCopy = $visualState === 'optimal' ? 'Semua parameter berada dalam rentang ideal.' : 'Terdapat parameter yang perlu ditangani.';
    $rows = [
        ['pH', $kolam->ph, '', '8 – 11', $kolam->statusParameter('ph')],
        ['Suhu Air', $kolam->suhu, '°C', '20 – 30', $kolam->statusParameter('suhu')],
        ['Cahaya', number_format($kolam->cahaya, 0, ',', '.'), 'lux', '1.000 – 3.500', $kolam->statusParameter('cahaya')],
        ['Kekeruhan', $kolam->kekeruhan, 'NTU', '—', 'STABIL'],
        ['TDS', number_format($kolam->tds, 0, ',', '.'), 'ppm', '—', 'STABIL'],
    ];
@endphp

@section('content')
    <div class="twin-filter">@include('partials.pond-picker')</div>

    <div class="twin-dashboard">
        <section class="panel twin-visual">
            <div class="panel-title"><h2>▣ Digital Twin · {{ $kolam->nama }}</h2><span class="badge {{ $kolam->isOptimal() ? 'good' : 'warn' }}">● {{ $kolam->status() }}</span></div>
            <div class="twin-pool twin-pool--{{ $visualState }}">
                <img src="{{ asset('assets/digital-twin-spirulina-pond.jpeg') }}" alt="Visualisasi kolam budidaya Spirulina" />
                <span class="twin-pool-status" aria-hidden="true">{{ $visualState === 'optimal' ? '●' : '!' }}</span>
                <small>Simulasi visual kondisi kolam berdasarkan data sensor terkini</small>
            </div>
        </section>

        <div class="twin-side">
            <section class="panel twin-status-summary twin-status-summary--{{ $visualState }}">
                <div><h2>Status Kolam</h2><b>{{ $statusText }}</b></div>
                <p>{{ $statusCopy }}</p>
            </section>
            <section class="panel active-params twin-actual-params">
                <h2>Parameter Aktual</h2>
                @foreach ($rows as $r)
                    <p><span>{{ $r[0] }}</span><strong>{{ $r[1] }} <small>{{ $r[2] }}</small></strong><em>{{ $r[3] }}</em><b class="twin-status-{{ strtolower($r[4]) }}">{{ $r[4] }}</b></p>
                @endforeach
            </section>
            <section class="panel growth-summary">
                <h2>⌁ Ringkasan Pertumbuhan</h2>
                <strong>{{ $kolam->biomassa }}</strong><small>kg/m³ saat ini</small>
                <p><span>Estimasi Panen</span><b>{{ $kolam->prediksi_panen }}</b></p>
            </section>
        </div>
    </div>
@endsection
