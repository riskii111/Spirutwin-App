@extends('layouts.app')

@section('title', 'Dashboard Utama')
@section('subtitle', 'Ringkasan kondisi budidaya Spirulina secara real-time')

@section('content')
    <div class="welcome">
        <div><p>Selamat {{ now('Asia/Jakarta')->hour < 15 ? 'siang' : 'sore' }}, Pembudidaya <span>👋</span></p><h1>Budidaya sehat, panen lebih tepat.</h1></div>
        <button class="outline-btn" data-refresh>↻ Perbarui data</button>
    </div>

    <div class="stat-grid">
        <article class="stat-card cyan"><div class="stat-icon">≋</div><p>Total Kolam</p><strong>{{ $kolams->count() }}</strong><small>Kolam aktif</small><em>Semua kolam terpantau</em></article>
        <article class="stat-card green"><div class="stat-icon">♧</div><p>Status Kolam</p><strong>{{ $good }} <small>Optimal</small></strong><small><b class="amber-text">{{ $attention }} perlu perhatian</b></small><em>{{ $kolams->count() ? round($good / $kolams->count() * 100) : 0 }}% kondisi ideal</em></article>
        <article class="stat-card purple"><div class="stat-icon">◌</div><p>Rata-rata Biomassa</p><strong>{{ number_format($avgBiomassa, 2) }} <small>kg/m³</small></strong><small>Akumulasi semua kolam</small><em>Data terkini</em></article>
        <article class="stat-card orange"><div class="stat-icon">♧</div><p>Peringatan Aktif</p><strong id="statAlertCount">{{ $alerts->count() }}</strong><small>Butuh tindak lanjut</small><em class="amber-text"><a href="{{ route('notifikasi') }}" style="color:inherit">Cek notifikasi</a></em></article>
        <article class="stat-card lime"><div class="stat-icon">▣</div><p>Panen Terdekat</p><strong>{{ $nearest?->prediksi_panen ?? '-' }}</strong><small>{{ $nearest?->nama ?? 'Belum ada data kolam' }}</small><em>Estimasi terdekat</em></article>
    </div>

    <div class="main-grid">
        <section class="panel table-panel">
            <div class="panel-title">
                <div><h2>Ringkasan Semua Kolam <span class="info">i</span></h2><p>Pembaruan sensor terakhir: baru saja</p></div>
                <a href="{{ route('kolam.index') }}">Lihat semua →</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Kolam</th><th>Status</th><th>pH</th><th>Suhu</th><th>Cahaya</th><th>Biomassa</th><th>Prediksi Panen</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($kolams as $k)
                        <tr>
                            <td><strong>{{ $k->nama }}</strong><small>{{ $k->device_id }}</small></td>
                            <td><span class="badge {{ $k->isOptimal() ? 'good' : 'warn' }}" data-live-kolam="{{ $k->kode }}" data-live-field="status">● {{ $k->status() }}</span></td>
                            <td data-live-kolam="{{ $k->kode }}" data-live-field="ph">{{ $k->ph }}</td>
                            <td data-live-kolam="{{ $k->kode }}" data-live-field="suhu">{{ $k->suhu }} °C</td>
                            <td data-live-kolam="{{ $k->kode }}" data-live-field="cahaya">{{ number_format($k->cahaya, 0, ',', '.') }} lux</td>
                            <td><strong>{{ $k->biomassa }}</strong> kg/m³</td>
                            <td class="harvest">{{ $k->prediksi_panen }}</td>
                            <td><a class="detail-btn" href="{{ route('kolam.show', $k->kode) }}">Detail</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <aside class="right-col">
            <section class="panel health-panel">
                <div class="panel-title"><div><h2>Kesehatan Budidaya</h2><p>Rata-rata kondisi {{ $kolams->count() }} kolam</p></div></div>
                @php $healthScore = $kolams->count() ? round(60 + ($good / $kolams->count()) * 40) : 0; @endphp
                <div class="health-ring"><div><strong>{{ $healthScore }}</strong><span>/100</span><small>{{ $healthScore >= 80 ? 'BAIK' : 'PERLU PERHATIAN' }}</small></div></div>
                <div class="health-bars">
                    <p><span>Parameter ideal</span><b>{{ $good }}/{{ $kolams->count() }}</b></p>
                    <div><i style="width:{{ $kolams->count() ? round($good / $kolams->count() * 100) : 0 }}%"></i></div>
                    <p><span>Sensor aktif</span><b>{{ $kolams->count() * 5 }}/{{ $kolams->count() * 5 }}</b></p>
                    <div><i style="width:100%"></i></div>
                </div>
            </section>
        </aside>
    </div>

    <section class="panel notices">
        <div class="panel-title"><div><h2>Notifikasi & Rekomendasi</h2><p>Prioritas tindakan pembudidaya</p></div><a href="{{ route('notifikasi') }}">Lihat semua</a></div>
        @forelse ($alerts->take(3) as $a)
            <div class="notice warning"><b>!</b><div><strong>{{ $a['kolam']->nama }}: {{ $a['message'] }}</strong><p>Nilai saat ini {{ $a['value'] }} · Ideal {{ $a['ideal'] }}</p></div><time>{{ \Illuminate\Support\Carbon::parse($a['timestamp'])->timezone('Asia/Jakarta')->format('H:i') }}</time></div>
        @empty
            <div class="notice"><b>✓</b><div><strong>Semua kolam dalam kondisi optimal</strong><p>Tidak ada peringatan aktif saat ini.</p></div></div>
        @endforelse
    </section>
@endsection
