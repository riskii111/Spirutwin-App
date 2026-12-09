@extends('layouts.app')

@section('title', 'Pengaturan')
@section('subtitle', 'Sistem, akun, dan koneksi perangkat SPIRUTWIN')

@section('content')
    <div class="settings-grid">
        <section class="panel">
            <h2>Sistem IoT</h2>
            <p>Interval sensor<br/>Setiap 5 menit (hardware) / 8 detik (simulasi realtime)</p>
            <p>Protokol komunikasi<br/>WiFi / MQTT</p>
            <p>Database Server<br/><span class="ok-text">● Terhubung (MySQL)</span></p>
        </section>
        <section class="panel">
            <h2>Notifikasi</h2>
            <p>Tampilan Telegram Bot<br/>
                @if($telegramConnected)
                    <span class="ok-text">● Terhubung</span>
                @else
                    <span class="amber-text">● Belum terhubung (isi TELEGRAM_BOT_TOKEN di .env)</span>
                @endif
            </p>
            <p>Pengguna Berlangganan<br/><strong>{{ $telegramSubscribers }}</strong> pengguna aktif menerima notifikasi</p>
            <p>Status pesan<br/>Mengikuti kondisi sensor secara otomatis, dihitung dari database</p>
        </section>
        <section class="panel">
            <h2>Akun</h2>
            <p>Pembudidaya<br/>Politeknik Negeri Sambas</p>
            <p>Peran<br/>Administrator Budidaya</p>
        </section>
    </div>
@endsection
