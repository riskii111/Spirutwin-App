@extends('layouts.app')

@section('title', 'Semua Kolam')
@section('subtitle', $kolams->count() . ' kolam aktif · Data diperbarui otomatis')

@section('content')
    <div class="page-intro">
        <span class="eyebrow">MONITORING KOLAM</span>
        <div class="toolbar">
            <div>
                <h1>Kondisi setiap kolam budidaya</h1>
                <p>Satu sumber data (database MySQL) digunakan secara konsisten oleh semua halaman.</p>
            </div>
            <button type="button" class="detail-btn" onclick="document.getElementById('modalTambahKolam').style.display='flex'">+ Tambah Kolam</button>
        </div>
    </div>

    @if (session('status'))
        <div class="panel" style="margin-bottom:16px;padding:12px 16px;">
            <span class="ok-text">✓ {{ session('status') }}</span>
        </div>
    @endif
    @error('kode')
        <div class="panel" style="margin-bottom:16px;padding:12px 16px;"><span class="reason">⚠ {{ $message }}</span></div>
    @enderror

    <div class="pond-cards">
        @foreach ($kolams as $k)
        <article class="pond-card {{ $k->isOptimal() ? '' : 'attention-card' }}">
            <div class="pond-card-top">
                <div><span class="eyebrow">{{ $k->device_id }}</span><h2>{{ $k->nama }}</h2></div>
                <span class="badge {{ $k->isOptimal() ? 'good' : 'warn' }}">● {{ $k->status() }}</span>
            </div>
            <div class="pond-readings">
                <span>pH <b>{{ $k->ph }}</b></span>
                <span>Suhu <b>{{ $k->suhu }}°C</b></span>
                <span>Cahaya <b>{{ number_format($k->cahaya, 0, ',', '.') }} lux</b></span>
                <span>Kekeruhan <b>{{ $k->kekeruhan }} NTU</b></span>
                <span>TDS <b>{{ number_format($k->tds, 0, ',', '.') }} ppm</b></span>
            </div>
            <p class="{{ $k->isOptimal() ? 'ok-text' : 'reason' }}">
                {{ $k->isOptimal() ? '● Semua parameter utama berada dalam rentang ideal.' : '⚠ ' . implode(', ', array_map('ucfirst', $k->problems())) . ' berada di luar rentang ideal.' }}
            </p>
            <div class="pond-card-foot">
                <span>Biomassa <strong>{{ $k->biomassa }} kg/m³</strong></span>
                <span>Panen <strong>{{ $k->prediksi_panen }}</strong></span>
                <a class="detail-btn" href="{{ route('kolam.show', $k->kode) }}">Lihat Detail</a>
            </div>
        </article>
        @endforeach
    </div>

    {{-- Modal Tambah Kolam --}}
    <div id="modalTambahKolam" style="display:none;position:fixed;inset:0;background:#000a;z-index:50;align-items:center;justify-content:center;">
        <div class="panel" style="width:400px;max-width:92vw;padding:24px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
                <h2 style="margin:0;">Tambah Kolam Baru</h2>
                <button type="button" onclick="document.getElementById('modalTambahKolam').style.display='none'" class="detail-btn" style="padding:4px 9px;">✕</button>
            </div>

            <form method="POST" action="{{ route('kolam.store') }}">
                @csrf
                <p class="select-label" style="margin-bottom:6px;">Kode Kolam (unik, misal K05)</p>
                <input type="text" name="kode" required maxlength="10" placeholder="K05"
                    style="width:100%;background:#102033;border:1px solid #2e495d;border-radius:6px;padding:10px;color:#e5eff1;margin-bottom:14px;text-transform:uppercase;">

                <p class="select-label" style="margin-bottom:6px;">Nama Kolam</p>
                <input type="text" name="nama" required placeholder="Kolam 05"
                    style="width:100%;background:#102033;border:1px solid #2e495d;border-radius:6px;padding:10px;color:#e5eff1;margin-bottom:14px;">

                <p class="select-label" style="margin-bottom:6px;">ID Perangkat Sensor</p>
                <input type="text" name="device_id" required placeholder="ESP32-05"
                    style="width:100%;background:#102033;border:1px solid #2e495d;border-radius:6px;padding:10px;color:#e5eff1;margin-bottom:18px;">

                <p class="reason" style="margin-bottom:18px;">Parameter sensor (pH, suhu, dll) akan diisi nilai default dulu, lalu terisi otomatis begitu perangkat mulai mengirim data.</p>

                <div style="display:flex;gap:10px;">
                    <button type="button" onclick="document.getElementById('modalTambahKolam').style.display='none'" class="outline-btn" style="flex:1;">Batal</button>
                    <button type="submit" class="primary-btn" style="flex:1;margin:0;">Tambah Kolam</button>
                </div>
            </form>
        </div>
    </div>
@endsection
