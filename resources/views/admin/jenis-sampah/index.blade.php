<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jenis Sampah - Bank Sampah RW 04</title>

    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/jenis-sampah.css',
        'resources/js/jenis-sampah.js'
    ])
</head>
<body class="jenis-page">

    <div class="admin-scroll-progress" aria-hidden="true"></div>

    <aside class="sidebar">
        <div class="logo">EV</div>

        <a href="{{ route('admin.dashboard') }}" class="menu-item">
            <span>⌂</span>Home
        </a>

        <a href="{{ route('admin.nasabah.index') }}" class="menu-item">
            <span>♙</span>Nasabah
        </a>

        <a href="{{ route('admin.jenis-sampah.index') }}" class="menu-item active">
            <span>♻</span>Jenis Sampah
        </a>

        <a href="{{ route('admin.pengumpulan.index') }}" class="menu-item">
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

    <main class="jenis-main">

        <header class="jenis-topbar">
            <div>
                <span class="jenis-breadcrumb">Dashboard / Data Master / Jenis Sampah</span>
                <h1>Jenis Sampah</h1>
                <p>Kelola kategori sampah dan harga per kilogram untuk kebutuhan penimbangan.</p>
            </div>

            <div class="jenis-admin">
                <div class="jenis-admin-icon">♙</div>
                <div>
                    <strong>Administrator</strong>
                    <span>Pengelola Bank Sampah</span>
                </div>
            </div>
        </header>

        <section class="jenis-hero">
            <div class="jenis-hero-content">
                <span class="jenis-eyebrow">PENGELOLAAN DATA SAMPAH</span>
                <h2>Atur Kategori dan<br>Nilai Sampah</h2>
                <p>
                    Kelola jenis sampah beserta harga per kilogram sebagai acuan
                    dalam proses penimbangan dan perhitungan nilai sampah.
                </p>
                <button class="jenis-primary-btn" id="addJenisBtn" type="button">
                    <span>＋</span> Tambah Jenis Sampah
                </button>
            </div>

            <div class="jenis-hero-decoration" aria-hidden="true">
                <div class="jenis-decoration-circle">♻</div>
                <span>DATA MASTER</span>
            </div>
        </section>

        <section class="jenis-summary">
            <article class="jenis-summary-card" data-jenis-reveal>
                <div class="jenis-summary-icon green">♻</div>
                <div>
                    <span>Total Jenis Sampah</span>
                    <strong id="totalJenis">{{ $totalJenis }}</strong>
                    <small>Seluruh kategori tersimpan</small>
                </div>
            </article>

            <article class="jenis-summary-card" data-jenis-reveal>
                <div class="jenis-summary-icon light">✓</div>
                <div>
                    <span>Jenis Aktif</span>
                    <strong id="totalAktif">{{ $totalAktif }}</strong>
                    <small>Dapat digunakan untuk penimbangan</small>
                </div>
            </article>

            <article class="jenis-summary-card" data-jenis-reveal>
                <div class="jenis-summary-icon soft">Ⅱ</div>
                <div>
                    <span>Jenis Nonaktif</span>
                    <strong id="totalNonaktif">{{ $totalNonaktif }}</strong>
                    <small>Tidak digunakan untuk penimbangan baru</small>
                </div>
            </article>
        </section>

        <section class="jenis-table-section" data-jenis-reveal>
            <div class="jenis-table-heading">
                <div>
                    <span class="jenis-section-label">DATA MASTER</span>
                    <h2>Daftar Jenis Sampah</h2>
                    <p>Informasi kategori, harga, dan status jenis sampah.</p>
                </div>

                <button class="jenis-primary-btn" id="addJenisBtnTop" type="button">
                    ＋ Tambah Jenis Sampah
                </button>
            </div>

            <div class="jenis-toolbar">
                <div class="jenis-search">
                    <span>⌕</span>
                    <input
                        type="search"
                        id="searchJenis"
                        placeholder="Cari nama jenis sampah..."
                        autocomplete="off"
                    >
                </div>

                <div class="jenis-result-count">
                    Menampilkan <strong id="visibleJenis">0</strong> data
                </div>
            </div>

            <div class="jenis-table-wrap">
                <table class="jenis-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Jenis Sampah</th>
                            <th>Harga per Kg</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="jenisTableBody">
                        <tr>
                            <td colspan="5" class="jenis-loading">
                                <span class="jenis-loader"></span>
                                Memuat data jenis sampah...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="jenis-mobile-note">
                Geser tabel ke samping untuk melihat seluruh kolom.
            </div>
        </section>

        <section class="jenis-info" data-jenis-reveal>
            <div class="jenis-info-icon">ⓘ</div>
            <div>
                <strong>Informasi penggunaan data</strong>
                <p>
                    Jenis sampah dengan status aktif dapat dipilih dalam proses
                    penimbangan. Perubahan harga berlaku sebagai acuan untuk
                    transaksi penimbangan berikutnya. Riwayat transaksi yang
                    sudah tersimpan tetap dipertahankan.
                </p>
            </div>
        </section>

        <footer class="jenis-footer">
            © {{ date('Y') }} Bank Sampah RW 04 Cikokol.
            Bersama menjaga lingkungan yang lebih bersih.
        </footer>
    </main>

    <!-- MODAL TAMBAH / EDIT -->
    <div class="jenis-modal" id="jenisModal" aria-hidden="true">
        <div class="jenis-modal-backdrop" data-close-jenis></div>

        <div class="jenis-modal-panel">
            <div class="jenis-modal-heading">
                <div>
                    <span class="jenis-section-label">FORMULIR DATA MASTER</span>
                    <h2 id="jenisModalTitle">Tambah Jenis Sampah</h2>
                    <p id="jenisModalDescription">Masukkan informasi kategori sampah.</p>
                </div>
                <button type="button" class="jenis-close-btn" data-close-jenis>×</button>
            </div>

            <form id="jenisForm">
                <label class="jenis-form-label">
                    Nama Jenis Sampah <span>*</span>
                    <input
                        type="text"
                        id="jenisNama"
                        name="nama"
                        placeholder="Contoh: Plastik, Kardus, Kertas"
                        maxlength="255"
                        required
                    >
                </label>

                <label class="jenis-form-label">
                    Harga per Kilogram (Rp) <span>*</span>
                    <input
                        type="number"
                        id="jenisHarga"
                        name="harga_per_kg"
                        placeholder="Contoh: 2500"
                        min="0"
                        step="any"
                        required
                    >
                    <small>Masukkan harga dalam Rupiah tanpa tanda titik atau koma.</small>
                </label>

                <div class="jenis-form-error" id="jenisFormError"></div>

                <div class="jenis-modal-actions">
                    <button type="button" class="jenis-secondary-btn" data-close-jenis>
                        Batal
                    </button>
                    <button type="submit" class="jenis-primary-btn" id="jenisSaveBtn">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="jenis-toast" id="jenisToast" role="status" aria-live="polite"></div>

</body>
</html>