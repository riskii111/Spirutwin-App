@extends('layouts.app')

@section('title', 'Riwayat Data')
@section('subtitle', 'Log historis seluruh pembacaan sensor dari database')

@section('content')
    <div class="history-filters">
        <label>Kolam
            <select id="historyPond">
                <option value="all">Semua Kolam</option>
                @foreach ($kolams as $k)<option value="{{ $k->kode }}">{{ $k->nama }}</option>@endforeach
            </select>
        </label>
        <label>Dari Tanggal<input id="historyStart" type="date"></label>
        <label>Sampai Tanggal<input id="historyEnd" type="date"></label>
        <button class="primary-btn" id="filterHistory" type="button">Filter</button>
        <button class="outline-btn" id="resetHistory" type="button">Reset</button>
    </div>

    <section class="panel table-panel history-table">
        <div class="panel-title"><div><h2>◷ Log Pembacaan Sensor</h2><p id="historyCount">{{ $readings->count() }} data tersimpan dari database</p></div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Waktu</th><th>Kolam</th><th>pH</th><th>Suhu</th><th>Cahaya</th><th>Kekeruhan</th><th>TDS</th><th>Biomassa</th></tr></thead>
                <tbody id="historyBody">
                    @include('partials.riwayat-rows')
                </tbody>
            </table>
        </div>
    </section>
@endsection
