@extends('layouts.app')

@php $q = $kolam->problems(); @endphp

@section('title', 'Detail ' . $kolam->nama)
@section('subtitle', $kolam->device_id . ' · Data sensor terbaru dari database')

@section('content')
    <div class="detail-hero">
        <div><span class="eyebrow">KONDISI KOLAM</span><h1>{{ $kolam->nama }}</h1><p>{{ $kolam->device_id }} &nbsp; <span class="badge {{ $kolam->isOptimal() ? 'good' : 'warn' }}">● {{ $kolam->status() }}</span></p></div>
        <a class="outline-btn" href="{{ route('kolam.index') }}">← Kembali</a>
    </div>

    <section class="analysis-banner {{ count($q) ? 'attention-banner' : '' }}">
        <b>{{ count($q) ? '⚠ Analisis kondisi: ' . count($q) . ' parameter di luar rentang ideal' : '✓ Analisis kondisi: semua parameter berada dalam rentang ideal' }}</b>
        <p>{{ count($q) ? 'Sistem mendeteksi penyimpangan yang memerlukan pemantauan dan penyesuaian bertahap.' : 'Kolam mendukung pertumbuhan Spirulina.' }}</p>
    </section>

    @include('partials.sensor-grid', ['kolam' => $kolam])

    <div class="detail-lower">
        <section class="panel">
            <h2>Analisis Sistem</h2>
            <p>{{ count($q) ? count($q) . ' parameter berada di luar kondisi ideal.' : 'Tidak ada parameter utama di luar kondisi ideal.' }}</p>
            <ul>
                @forelse ($q as $key)
                    <li>
                        @if ($key === 'ph') pH berada di luar rentang ideal 8–11.
                        @elseif ($key === 'suhu') Suhu berada di luar batas ideal 20–30°C.
                        @else Intensitas cahaya berada di luar kebutuhan ideal 1.000–3.500 lux.
                        @endif
                    </li>
                @empty
                    <li>pH, suhu, dan cahaya dalam rentang ideal.</li>
                @endforelse
            </ul>
        </section>
        <section class="panel recommendation">
            <h2>Rekomendasi</h2>
            <p>Periksa media kultur dan sesuaikan parameter secara bertahap.</p>
            <p>Pantau kembali pada pembacaan sensor berikutnya.</p>
        </section>
    </div>
@endsection
