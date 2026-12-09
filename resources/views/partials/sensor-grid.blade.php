@php
    $bad = [
        'ph' => $kolam->ph < 8 ? 'Di bawah ideal' : ($kolam->ph > 11 ? 'Di atas ideal' : ''),
        'suhu' => $kolam->suhu > 30 ? 'Di atas ideal' : ($kolam->suhu < 20 ? 'Di bawah ideal' : ''),
        'cahaya' => $kolam->cahaya < 1000 ? 'Di bawah ideal' : ($kolam->cahaya > 3500 ? 'Di atas ideal' : ''),
        'kekeruhan' => $kolam->kekeruhan > 20 ? 'Di atas ideal' : '',
        'tds' => $kolam->tds < 1000 ? 'Di bawah ideal' : ($kolam->tds > 1600 ? 'Di atas ideal' : ''),
    ];
@endphp
<div class="parameter-grid sensor-grid">
    <article class="parameter {{ $bad['ph'] ? 'needs-attention' : '' }}">
        <div class="parameter-head"><span>pH Air</span><b class="badge {{ $bad['ph'] ? 'warn' : 'good' }}">{{ $bad['ph'] ? '⚠ Perhatian' : 'Optimal' }}</b></div>
        <strong data-live-kolam="{{ $kolam->kode }}" data-live-field="ph">{{ $kolam->ph }}</strong>
        <p>Ideal: <b>8.00 – 11.00</b> · kondisi basa</p>
        <em class="{{ $bad['ph'] ? '' : 'ok-text' }}">{{ $bad['ph'] ?: '● Dalam rentang ideal' }}</em>
    </article>
    <article class="parameter {{ $bad['suhu'] ? 'needs-attention' : '' }}">
        <div class="parameter-head"><span>Suhu Air</span><b class="badge {{ $bad['suhu'] ? 'warn' : 'good' }}">{{ $bad['suhu'] ? '⚠ Perhatian' : 'Optimal' }}</b></div>
        <strong><span data-live-kolam="{{ $kolam->kode }}" data-live-field="suhu">{{ $kolam->suhu }}</span> <small>°C</small></strong>
        <p>Ideal: <b>20 – 30 °C</b> · optimum 25–30 °C</p>
        <em class="{{ $bad['suhu'] ? '' : 'ok-text' }}">{{ $bad['suhu'] ?: '● Dalam rentang ideal' }}</em>
    </article>
    <article class="parameter {{ $bad['cahaya'] ? 'needs-attention' : '' }}">
        <div class="parameter-head"><span>Cahaya (BH1750)</span><b class="badge {{ $bad['cahaya'] ? 'warn' : 'good' }}">{{ $bad['cahaya'] ? '⚠ Perhatian' : 'Optimal' }}</b></div>
        <strong>{{ number_format($kolam->cahaya, 0, ',', '.') }} <small>lux</small></strong>
        <p>Ideal: <b>1.000 – 3.500 lux</b></p>
        <em class="{{ $bad['cahaya'] ? '' : 'ok-text' }}">{{ $bad['cahaya'] ?: '● Dalam rentang ideal' }}</em>
    </article>
    <article class="parameter">
        <div class="parameter-head"><span>Kekeruhan</span><b class="badge {{ $bad['kekeruhan'] ? 'warn' : 'good' }}">{{ $bad['kekeruhan'] ? '⚠ Perhatian' : 'Stabil' }}</b></div>
        <strong>{{ $kolam->kekeruhan }} <small>NTU</small></strong>
        <p>Batas alert kualitas air: 0 – 20 NTU</p>
        <em class="{{ $bad['kekeruhan'] ? '' : 'ok-text' }}">{{ $bad['kekeruhan'] ?: '● Parameter pemantauan' }}</em>
    </article>
    <article class="parameter">
        <div class="parameter-head"><span>TDS</span><b class="badge {{ $bad['tds'] ? 'warn' : 'good' }}">{{ $bad['tds'] ? '⚠ Perhatian' : 'Stabil' }}</b></div>
        <strong>{{ number_format($kolam->tds, 0, ',', '.') }} <small>ppm</small></strong>
        <p>Batas alert kualitas air: 1.000 – 1.600 ppm</p>
        <em class="{{ $bad['tds'] ? '' : 'ok-text' }}">{{ $bad['tds'] ?: '● Parameter pemantauan' }}</em>
    </article>
</div>
