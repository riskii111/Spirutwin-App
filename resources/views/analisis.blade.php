@extends('layouts.app')

@section('title', 'Grafik & Analisis')
@section('subtitle', 'Analisis perkembangan kondisi budidaya berdasarkan data sensor')

@section('content')
    <div class="analysis-filter">
        @include('partials.pond-picker')
        <label class="select-label">Rentang Waktu
            <select id="range">
                <option {{ $range === '24 Jam' ? 'selected' : '' }}>24 Jam</option>
                <option {{ $range === '7 Hari' ? 'selected' : '' }}>7 Hari</option>
                <option {{ $range === '30 Hari' ? 'selected' : '' }}>30 Hari</option>
            </select>
        </label>
        <button class="primary-btn" id="applyChart">Terapkan</button>
    </div>

    <div class="chart-grid">
        @foreach ($charts as $key => $meta)
            @php
                $values = $readings->pluck($key)->all();
                $last = end($values) ?: 0;
                $path = \App\Support\ChartPath::build($values ?: [0]);
                $labels = $readings->map(fn($r) => $r->recorded_at->timezone('Asia/Jakarta')->translatedFormat('d M'));
            @endphp
            <article class="panel compact-chart {{ $meta['color'] }}">
                <div class="chart-card-title">
                    <span>◒</span>
                    <div><h2>{{ $meta['label'] }}</h2><small>{{ $meta['ideal'] }}</small></div>
                    <strong>{{ in_array($key, ['cahaya','tds']) ? number_format($last,0,',','.') : $last }}{{ $meta['unit'] }}</strong>
                </div>
                <div class="chart-canvas">
                    <svg viewBox="0 0 520 100" preserveAspectRatio="none"><path d="{{ $path }}"/></svg>
                    <div class="chart-labels">@foreach ($labels as $l)<span>{{ $l }}</span>@endforeach</div>
                </div>
            </article>
        @endforeach
    </div>

    @php $q = $kolam->problems(); @endphp
    <section class="panel analysis-summary {{ count($q) ? 'attention-banner' : '' }}">
        <span class="eyebrow">ANALISIS KONDISI KOLAM</span>
        <h2>{{ $kolam->nama }} {{ count($q) ? 'mengalami penyimpangan pada ' . count($q) . ' parameter utama.' : 'berada dalam kondisi ideal.' }}</h2>
        <p>Data terakhir {{ $readings->last()?->recorded_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }} digunakan sebagai nilai kartu dan status kolam.</p>
    </section>
@endsection
