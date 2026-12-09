@extends('layouts.app')

@section('title', 'Bot Telegram')
@section('subtitle', 'Pusat alert otomatis untuk seluruh kolam')

@section('content')
    <div class="page-intro compact">
        <span class="eyebrow">{{ $alerts->count() }} PESAN AKTIF</span>
        <h1>Notifikasi kondisi kolam</h1>
        <p>Bot Telegram memberikan notifikasi kondisi kolam, peringatan parameter yang menyimpang, prediksi biomassa, dan rekomendasi waktu panen secara real-time.</p>
    </div>

    <div class="notification-list">
        @forelse ($alerts as $a)
            <article class="panel notification">
                <div class="alert-symbol">!</div>
                <div>
                    <span class="eyebrow">{{ strtoupper($a['kolam']->nama) }}</span>
                    <h2>{{ $a['message'] }}</h2>
                    <p>Nilai saat ini: <b>{{ $a['value'] }}</b> · Ideal: <b>{{ $a['ideal'] }}</b></p>
                    <p class="notification-action">Rekomendasi: {{ $a['action'] }}</p>
                    <small>● Masih perlu ditindaklanjuti · {{ \Illuminate\Support\Carbon::parse($a['timestamp'])->timezone('Asia/Jakarta')->format('H:i') }} WIB</small>
                </div>
                <a class="detail-btn" href="{{ route('kolam.show', $a['kolam']->kode) }}">Tinjau Kolam</a>
            </article>
        @empty
            <section class="panel notification-empty">
                <b>✓</b>
                <div><span class="eyebrow">SEMUA KOLAM OPTIMAL</span><h2>Tidak ada peringatan aktif</h2><p>Semua parameter berada dalam rentang ideal saat ini.</p></div>
            </section>
        @endforelse
    </div>
@endsection
