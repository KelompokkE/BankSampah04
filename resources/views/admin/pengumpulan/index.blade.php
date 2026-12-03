<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengumpulan Sampah - Bank Sampah RW 04</title>

    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/pengumpulan.css',
        'resources/js/pengumpulan.js'
    ])
</head>
<body class="pengumpulan-page">

<div class="admin-scroll-progress" aria-hidden="true"></div>

<aside class="sidebar">
    <div class="logo">EV</div>
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <span>⌂</span>Home
    </a>
    <a href="{{ route('admin.nasabah.index') }}" class="menu-item">
        <span>♙</span>Nasabah
    </a>
    <a href="{{ route('admin.pengumpulan.index') }}" class="menu-item active">
        <span>♻</span>Kumpul
    </a>
    <a href="{{ route('admin.penimbangan.index') }}" class="menu-item">
        <span>⚖</span>Timbang
    </a>
    <a href="{{ route('admin.rekap-bulanan.index') }}" class="menu-item">
        <span>▣</span>Rekap
    </a>
    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-icon" title="Keluar">⇥</button>
        </form>
    </div>
</aside>

<main class="pengumpulan-main">

    <header class="pengumpulan-topbar">
        <div>
            <span class="pengumpulan-breadcrumb">Dashboard / Pengumpulan</span>
            <h1>Pengumpulan Sampah</h1>
            <p>Catat pengambilan sampah dari rumah warga RW 04 secara tertib.</p>
        </div>
        <div class="pengumpulan-admin">
            <div class="pengumpulan-admin-icon">♙</div>
            <div>
                <strong>Administrator</strong>
                <span>Pengelola Bank Sampah</span>
            </div>
        </div>
    </header>

    <section class="pengumpulan-hero">
        <div class="pengumpulan-hero-content">
            <span class="pengumpulan-eyebrow">PENCATATAN SAMPAH WARGA</span>
            <h2>Setiap Rumah,<br>Kontribusi untuk Lingkungan.</h2>
            <p>
                Catat jenis dan berat sampah yang diambil dari setiap rumah.
                Data ini menjadi riwayat pengumpulan masing-masing nasabah.
            </p>
            <button type="button" class="pg-primary-btn" id="addPengumpulanBtn">
                <span>＋</span> Catat Pengumpulan
            </button>
        </div>
        <div class="pengumpulan-hero-art" aria-hidden="true">
            <div class="pg-art-circle">♻</div>
            <span>RW 04 · CIKOKOL</span>
        </div>
    </section>

    <section class="pg-summary">
        <article class="pg-summary-card" data-pg-reveal>
            <div class="pg-summary-icon">♻</div>
            <div>
                <span>Total Kunjungan</span>
                <strong id="totalKunjungan">0</strong>
                <small>Catatan pengumpulan</small>
            </div>
        </article>
        <article class="pg-summary-card" data-pg-reveal>
            <div class="pg-summary-icon">⚖</div>
            <div>
                <span>Total Berat Tercatat</span>
                <strong id="totalBerat">0 kg</strong>
                <small>Berat dari rumah warga</small>
            </div>
        </article>
        <article class="pg-summary-card" data-pg-reveal>
            <div class="pg-summary-icon">♙</div>
            <div>
                <span>Nasabah Berpartisipasi</span>
                <strong id="totalNasabahAktif">0</strong>
                <small>Nasabah dengan pengumpulan</small>
            </div>
        </article>
    </section>

    <section class="pg-table-section">
        <div class="pg-table-heading">
            <div>
                <span class="pg-section-label">RIWAYAT PENGAMBILAN</span>
                <h2>Daftar Pengumpulan</h2>
                <p>Catatan sampah yang diambil dari rumah masing-masing nasabah.</p>
            </div>
            <button type="button" class="pg-primary-btn" id="addPengumpulanBtnTop">
                ＋ Tambah Data
            </button>
        </div>

        <div class="pg-toolbar">
            <div class="pg-search">
                <span>⌕</span>
                <input type="search" id="searchPengumpulan"
                    placeholder="Cari nama, kode nasabah, jenis sampah..." autocomplete="off">
            </div>
            <div class="pg-count">
                Menampilkan <strong id="visiblePengumpulan">0</strong> catatan
            </div>
        </div>

        <div class="pg-table-wrap">
            <table class="pg-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nasabah</th>
                        <th>Jenis Sampah</th>
                        <th>Total Berat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pengumpulanTableBody">
                    <tr>
                        <td colspan="6" class="pg-loading">Memuat data pengumpulan...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="pg-mobile-note">Geser tabel ke samping untuk melihat seluruh kolom.</p>
    </section>

    <footer class="pg-footer">
        © {{ date('Y') }} Bank Sampah RW 04 Cikokol. Bersama menjaga lingkungan.
    </footer>
</main>

<!-- MODAL FORM -->
<div class="pg-modal" id="pengumpulanModal" aria-hidden="true">
    <div class="pg-modal-backdrop" data-pg-close></div>
    <div class="pg-modal-panel">
        <div class="pg-modal-heading">
            <div>
                <span class="pg-section-label">FORMULIR PENGUMPULAN</span>
                <h2 id="pgModalTitle">Catat Pengumpulan</h2>
                <p>Masukkan informasi pengambilan sampah dari rumah warga.</p>
            </div>
            <button type="button" class="pg-close-btn" data-pg-close>×</button>
        </div>

        <div class="pg-form-error" id="pgFormError"></div>

        <form id="pengumpulanForm">
            <input type="hidden" id="pengumpulanId">

            <div class="pg-form-grid">
                <label class="pg-field pg-field-full">
                    Nasabah <span>*</span>
                    <select id="pgNasabah" required>
                        <option value="">Pilih nasabah</option>
                        @foreach ($nasabah as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->kode_nasabah }} — {{ $item->nama }} (RT {{ $item->rt }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="pg-field pg-field-full">
                    Tanggal Pengumpulan <span>*</span>
                    <input type="date" id="pgTanggal" required
                        value="{{ now()->format('Y-m-d') }}">
                </label>
            </div>

            <div class="pg-detail-heading">
                <div>
                    <h3>Rincian Sampah</h3>
                    <p>Tambahkan jenis sampah dan berat hasil penimbangan di rumah.</p>
                </div>
                <button type="button" class="pg-add-detail" id="addDetailBtn">＋ Tambah Jenis</button>
            </div>

            <div id="pgDetailList"></div>

            <div class="pg-total-box">
                <span>Total berat pengumpulan</span>
                <strong id="pgTotalBerat">0,00 kg</strong>
            </div>

            <div class="pg-modal-actions">
                <button type="button" class="pg-secondary-btn" data-pg-close>Batal</button>
                <button type="submit" class="pg-primary-btn" id="pgSubmitBtn">Simpan Pengumpulan</button>
            </div>
        </form>
    </div>
</div>

<div class="pg-toast" id="pgToast"></div>

@php
    $jenisSampahJson = $jenisSampah->map(fn ($item) => [
        'id' => $item->id,
        'nama' => $item->nama,
    ])->values()->toJson(
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    );

    $nasabahJson = $nasabah->map(fn ($item) => [
        'id' => $item->id,
        'nama' => $item->nama,
        'kode' => $item->kode_nasabah,
        'rt' => $item->rt,
    ])->values()->toJson(
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    );
@endphp

<script>
    window.pengumpulanConfig = {
        jenisSampah: {!! $jenisSampahJson !!},
        nasabah: {!! $nasabahJson !!}
    };
</script>

</body>
</html>