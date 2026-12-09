<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | SPIRUTWIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    {{-- Bootstrap 5 dipakai untuk grid/utility & komponen form tambahan (modal, dsb) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Desain asli SPIRUTWIN tetap dipakai sebagai tampilan utama --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/overrides.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/refinement.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/weather.css') }}" />
    @stack('styles')
</head>
<body data-realtime-url="{{ route('api.realtime') }}">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark"><img src="{{ asset('assets/spirutwin-logo-mark-white.jpeg') }}" alt="Logo SPIRUTWIN" /></div>
            <div><strong>SPIRUTWIN</strong><span>Smart Monitoring Spirulina</span></div>
        </div>
        <div class="nav-label">MENU UTAMA</div>
        <nav>
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>⌂</span>Dashboard</a>
            <a class="{{ request()->routeIs('kolam.*') ? 'active' : '' }}" href="{{ route('kolam.index') }}"><span>≋</span>Semua Kolam</a>
            <a class="{{ request()->routeIs('monitoring') ? 'active' : '' }}" href="{{ route('monitoring') }}"><span>◉</span>Monitoring Real-time</a>
            <a class="{{ request()->routeIs('analisis') ? 'active' : '' }}" href="{{ route('analisis') }}"><span>⌁</span>Grafik & Analisis</a>
            <a class="{{ request()->routeIs('biomassa') ? 'active' : '' }}" href="{{ route('biomassa') }}"><span>◌</span>Prediksi Biomassa</a>
            <a class="{{ request()->routeIs('twin') ? 'active' : '' }}" href="{{ route('twin') }}"><span>◈</span>Digital Twin</a>
            <a class="{{ request()->routeIs('riwayat') ? 'active' : '' }}" href="{{ route('riwayat') }}"><span>▣</span>Riwayat Data</a>
            <a class="{{ request()->routeIs('data-petani') ? 'active' : '' }}" href="{{ route('data-petani') }}"><span>☺</span>Data Petani</a>
            <a class="{{ request()->routeIs('notifikasi') ? 'active' : '' }}" href="{{ route('notifikasi') }}"><span>♧</span>Bot Telegram <b id="navAlertBadge" hidden>0</b></a>
            <a class="{{ request()->routeIs('pengaturan') ? 'active' : '' }}" href="{{ route('pengaturan') }}"><span>⚙</span>Pengaturan</a>
            <a class="{{ request()->routeIs('simulator') ? 'active' : '' }}" href="{{ route('simulator') }}"><span>◉</span>Sensor Simulator</a>
        </nav>
        <div class="sidebar-foot">© {{ date('Y') }} SPIRUTWIN<br />Tech Crusaders · Politeknik Negeri Sambas</div>
    </aside>

    <main id="dashboard">
        <header>
            <button class="mobile-menu" aria-label="Buka menu">☰</button>
            <div class="page-title"><span>@yield('title', 'Dashboard')</span><small>@yield('subtitle')</small></div>
            <div class="header-right">
                <span class="connected" id="connStatus">● Terhubung</span>
                <span class="date">▣ <span id="liveDate"></span></span>
                <span class="clock">◷ <time id="liveClock"></time></span>
                <div class="user"><div>PS</div><span>Pembudidaya</span>⌄</div>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>

    <div class="toast" role="status"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
