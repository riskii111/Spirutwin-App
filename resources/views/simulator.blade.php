@extends('layouts.app')

@section('title', 'Sensor Simulator')
@section('subtitle', 'Virtual hardware untuk mengirim pembacaan sensor ke database SPIRUTWIN')

@section('content')
    <div class="page-intro compact">
        <span class="eyebrow">VIRTUAL ESP32</span>
        <h1>Sensor Simulator</h1>
        <p>Setiap sampel yang dikirim benar-benar tersimpan ke tabel <code>sensor_readings</code> di database.</p>
    </div>

    <div class="simulator-layout">
        <section class="panel simulator-control">
            <h2>Konfigurasi Simulator</h2>
            <div class="sim-fields">
                <label>Kolam
                    <select id="simPond">
                        @foreach ($kolams as $k)<option value="{{ $k->kode }}">{{ $k->nama }}</option>@endforeach
                    </select>
                </label>
                <label>Kondisi
                    <select id="simScenario">
                        @foreach ($scenarios as $key => $s)<option value="{{ $key }}">{{ $s['label'] }}</option>@endforeach
                    </select>
                </label>
                <label>Interval
                    <select id="simInterval">
                        <option value="5000">5 detik</option>
                        <option value="10000">10 detik</option>
                        <option value="30000">30 detik</option>
                        <option value="60000">1 menit</option>
                    </select>
                </label>
            </div>
            <div class="sim-actions">
                <button class="primary-btn" id="startSimulator" type="button">▶ START SIMULATOR</button>
                <button class="outline-btn" id="stopSimulator" type="button" disabled>■ STOP SIMULATOR</button>
            </div>
        </section>

        <section class="panel simulator-status">
            <h2>Simulator Status</h2>
            <p><span class="amber-text">● <span id="simStatusText">STOPPED</span></span></p>
            <p>API Response <b id="simResponse">Belum ada pengiriman</b></p>
            <p>Last Sent <b id="simLastSent">—</b></p>
        </section>
    </div>

    <section class="panel simulator-data">
        <div class="panel-title"><div><h2>Data Terakhir</h2><p>Nilai mengikuti base value dan variasi kecil per skenario.</p></div></div>
        <div class="sim-reading-grid" id="simReadingGrid">
            <p class="muted-copy">Tekan START SIMULATOR untuk mulai mengirim data.</p>
        </div>
    </section>

    <section class="panel simulator-log">
        <div class="panel-title"><div><h2>Log Pengiriman</h2><p>Untuk debugging dan demo.</p></div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Waktu</th><th>Kolam</th><th>pH</th><th>Suhu</th><th>Status</th></tr></thead>
                <tbody id="simLogBody">
                    @forelse ($recentLogs as $log)
                        <tr><td>{{ $log->recorded_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</td><td>{{ $log->kolam->nama }}</td><td>{{ $log->ph }}</td><td>{{ $log->suhu }}°C</td><td>SENT</td></tr>
                    @empty
                        <tr><td colspan="5">Belum ada pengiriman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
