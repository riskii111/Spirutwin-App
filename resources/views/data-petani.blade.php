@extends('layouts.app')

@section('title', 'Data Petani')
@section('subtitle', 'Kelola identitas Telegram dan penugasan kolam petani')

@section('content')
    <div class="page-intro compact">
        <span class="eyebrow">BOT TELEGRAM</span>
        <h1>Data Petani</h1>
        <p>Kelola identitas Telegram dan penugasan kolam petani.</p>
        <p style="margin-top:6px;">ⓘ Petani terdaftar otomatis saat menekan <b>/start</b> pada bot SPIRUTWIN.</p>
    </div>

    @if (session('status'))
        <div class="panel" style="margin-bottom:16px;padding:12px 16px;">
            <span class="ok-text">✓ {{ session('status') }}</span>
        </div>
    @endif

    <div class="stat-grid" style="grid-template-columns:repeat(4,1fr);">
        <article class="stat-card cyan"><div class="stat-icon">☺</div><p>Total Petani</p><strong>{{ $stats['total'] }}</strong><small>Semua petani terdaftar</small></article>
        <article class="stat-card green"><div class="stat-icon">▶</div><p>Aktif Menerima Notifikasi</p><strong>{{ $stats['aktif'] }}</strong><small>Sedang berlangganan</small></article>
        <article class="stat-card orange"><div class="stat-icon">●</div><p>Berhenti Berlangganan</p><strong>{{ $stats['berhenti'] }}</strong><small>Sudah kirim /berhenti</small></article>
        <article class="stat-card purple"><div class="stat-icon">≋</div><p>Kolam Tertugas</p><strong>{{ $stats['kolam_tertugas'] }}/{{ $stats['total_kolam'] }}</strong><small>Kolam yang diawasi petani</small></article>
    </div>

    <div class="toolbar" style="margin-top:20px;">
        <input type="text" id="searchPetani" placeholder="Cari nama, chat_id, atau username…"
            style="flex:1;max-width:360px;background:#102033;border:1px solid #2e495d;border-radius:6px;padding:10px 12px;color:#e5eff1;">
        <div class="select-label">
            <select id="filterStatus">
                <option value="">Semua status</option>
                <option value="aktif">Aktif</option>
                <option value="berhenti">Berhenti Berlangganan</option>
            </select>
        </div>
    </div>

    <section class="panel table-panel">
        <div class="table-wrap">
            <table id="tabelPetani">
                <thead>
                    <tr>
                        <th>Petani</th>
                        <th>Telegram</th>
                        <th>Status</th>
                        <th>Kolam</th>
                        <th>Terakhir Aktif</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subscribers as $subscriber)
                        <tr data-name="{{ strtolower($subscriber->first_name . ' ' . $subscriber->username . ' ' . $subscriber->chat_id) }}"
                            data-status="{{ $subscriber->is_active ? 'aktif' : 'berhenti' }}">
                            <td>
                                <strong>{{ $subscriber->first_name ?? 'Petani' }}</strong>
                                <small>Petani</small>
                            </td>
                            <td>
                                @if($subscriber->username)
                                    &#64;{{ $subscriber->username }}
                                @else
                                    <span style="color:#617b8e;">—</span>
                                @endif
                                <small>ID: {{ $subscriber->chat_id }}</small>
                            </td>
                            <td>
                                @if($subscriber->is_active)
                                    <span class="badge good">● Aktif</span>
                                @else
                                    <span class="badge warn">● Berhenti</span>
                                @endif
                            </td>
                            <td>{{ $subscriber->kolam->nama ?? '— belum ditugaskan' }}</td>
                            <td>{{ $subscriber->updated_at->diffForHumans() }}</td>
                            <td>
                                <button type="button" class="detail-btn"
                                    onclick="bukaModalKolam({{ $subscriber->id }}, '{{ addslashes($subscriber->first_name ?? 'Petani') }}', '{{ $subscriber->username ? '@'.addslashes($subscriber->username) : 'Tidak tersedia' }}', {{ $subscriber->kolam_id ?? 'null' }})">
                                    Ubah Kolam
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:30px;">Belum ada petani yang terhubung. Minta petani kirim <b>/start</b> ke bot Telegram Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Modal Ubah Penugasan Kolam --}}
    <div id="modalKolam" style="display:none;position:fixed;inset:0;background:#000a;z-index:50;align-items:center;justify-content:center;">
        <div class="panel" style="width:400px;max-width:92vw;padding:24px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
                <h2 style="margin:0;">Ubah Penugasan Kolam</h2>
                <button type="button" onclick="tutupModalKolam()" class="detail-btn" style="padding:4px 9px;">✕</button>
            </div>

            <form method="POST" id="formAssignKolam">
                @csrf
                <p class="select-label" style="margin-bottom:2px;">PETANI</p>
                <p id="modalNamaPetani" style="margin:0 0 12px;font:600 15px Outfit;"></p>

                <p class="select-label" style="margin-bottom:2px;">TELEGRAM</p>
                <p id="modalUsername" style="margin:0 0 12px;color:#a0b3bd;font-size:12px;"></p>

                <p class="select-label" style="margin-bottom:6px;">Pindahkan ke</p>
                <select name="kolam_id" id="modalKolamSelect"
                    style="width:100%;background:#102033;border:1px solid #2e495d;border-radius:6px;padding:10px;color:#e5eff1;margin-bottom:18px;">
                    <option value="">— Tidak ditugaskan —</option>
                    @foreach ($kolams as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }} ({{ $k->kode }})</option>
                    @endforeach
                </select>

                <div style="display:flex;gap:10px;">
                    <button type="button" onclick="tutupModalKolam()" class="outline-btn" style="flex:1;">Batal</button>
                    <button type="submit" class="primary-btn" style="flex:1;margin:0;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalKolam(id, nama, username, kolamId) {
            document.getElementById('modalNamaPetani').textContent = nama;
            document.getElementById('modalUsername').textContent = username;
            document.getElementById('modalKolamSelect').value = kolamId ?? '';
            document.getElementById('formAssignKolam').action = '/data-petani/' + id + '/assign';
            document.getElementById('modalKolam').style.display = 'flex';
        }
        function tutupModalKolam() {
            document.getElementById('modalKolam').style.display = 'none';
        }

        document.getElementById('searchPetani').addEventListener('input', filterTabelPetani);
        document.getElementById('filterStatus').addEventListener('change', filterTabelPetani);

        function filterTabelPetani() {
            const q = document.getElementById('searchPetani').value.toLowerCase();
            const status = document.getElementById('filterStatus').value;
            document.querySelectorAll('#tabelPetani tbody tr[data-name]').forEach(function (row) {
                const matchName = row.dataset.name.includes(q);
                const matchStatus = !status || row.dataset.status === status;
                row.style.display = (matchName && matchStatus) ? '' : 'none';
            });
        }
    </script>
@endsection
