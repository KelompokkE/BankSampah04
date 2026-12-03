<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Nasabah - Bank Sampah RW 04</title>

    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/nasabah.css',
        'resources/js/nasabah.js'
    ])
</head>
<body class="nasabah-page">

    <div class="admin-scroll-progress" aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">EV</div>

        <a href="{{ route('admin.dashboard') }}" class="menu-item">
            <span>⌂</span>Home
        </a>

        <a href="{{ route('admin.nasabah.index') }}" class="menu-item active">
            <span>♙</span>Nasabah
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
                <button type="submit" class="logout-icon" title="Keluar">
                    ⇥
                </button>
            </form>
        </div>
    </aside>

    <main class="nasabah-main">

        <!-- HEADER -->
        <header class="nasabah-topbar">
            <div>
                <span class="nasabah-breadcrumb">Dashboard / Data Nasabah</span>
                <h1>Data Nasabah</h1>
                <p>Kelola informasi warga yang terdaftar di Bank Sampah RW 04 Cikokol.</p>
            </div>

            <div class="nasabah-admin">
                <div class="nasabah-admin-icon">♙</div>
                <div>
                    <strong>Administrator</strong>
                    <span>Pengelola Bank Sampah</span>
                </div>
            </div>
        </header>

        <!-- HERO -->
        <section class="nasabah-hero">
            <div class="nasabah-hero-content">
                <span class="nasabah-eyebrow">PENGELOLAAN DATA WARGA</span>
                <h2>Kenali dan Kelola<br>Nasabah Bank Sampah</h2>
                <p>
                    Simpan dan perbarui informasi nasabah agar aktivitas
                    pengumpulan sampah di lingkungan RW 04 dapat dikelola
                    dengan lebih tertib.
                </p>
                <button class="nasabah-primary-btn" id="addNasabahBtn">
                    <span>＋</span> Tambah Nasabah
                </button>
            </div>

            <div class="nasabah-hero-decoration" aria-hidden="true">
                <div class="nasabah-decoration-circle">♙</div>
                <span>RW 04</span>
            </div>
        </section>

        <!-- SUMMARY -->
        <section class="nasabah-summary">
            <article class="nasabah-summary-card" data-nasabah-reveal>
                <div class="summary-icon green">♙</div>
                <div>
                    <span>Total Nasabah</span>
                    <strong id="totalNasabah">0</strong>
                    <small>Seluruh nasabah terdaftar</small>
                </div>
            </article>

            <article class="nasabah-summary-card" data-nasabah-reveal>
                <div class="summary-icon light">⌂</div>
                <div>
                    <span>Wilayah RT</span>
                    <strong>04</strong>
                    <small>RT 01 sampai RT 04</small>
                </div>
            </article>

            <article class="nasabah-summary-card" data-nasabah-reveal>
                <div class="summary-icon soft">♻</div>
                <div>
                    <span>Status Data</span>
                    <strong id="statusData">Aktif</strong>
                    <small>Data tersimpan dalam sistem</small>
                </div>
            </article>
        </section>

        <!-- TABLE -->
        <section class="nasabah-table-section" data-nasabah-reveal>
            <div class="nasabah-table-heading">
                <div>
                    <span class="nasabah-section-label">DATA WARGA</span>
                    <h2>Daftar Nasabah</h2>
                    <p>Informasi seluruh warga yang telah terdaftar.</p>
                </div>

                <button class="nasabah-primary-btn" id="addNasabahBtnTop">
                    ＋ Tambah Nasabah
                </button>
            </div>

            <div class="nasabah-toolbar">
                <div class="nasabah-search">
                    <span>⌕</span>
                    <input
                        type="search"
                        id="searchNasabah"
                        placeholder="Cari kode, nama, alamat, atau RT..."
                        autocomplete="off"
                    >
                </div>

                <div class="nasabah-result-count">
                    Menampilkan <strong id="visibleCount">0</strong> data
                </div>
            </div>

            <div class="nasabah-table-wrap">
                <table class="nasabah-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Nasabah</th>
                            <th>Nama Nasabah</th>
                            <th>Alamat</th>
                            <th>RT</th>
                            <th>Nomor Telepon</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="nasabahTableBody">
                        <tr>
                            <td colspan="8" class="nasabah-loading">
                                <span class="nasabah-loader"></span>
                                Memuat data nasabah...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="nasabah-mobile-note">
                Geser tabel ke samping untuk melihat seluruh kolom.
            </div>
        </section>

        <footer class="nasabah-footer">
            © {{ date('Y') }} Bank Sampah RW 04 Cikokol.
            Bersama menjaga lingkungan yang lebih bersih.
        </footer>

    </main>

    <!-- MODAL TAMBAH / EDIT -->
    <div class="nasabah-modal" id="nasabahModal" aria-hidden="true">
        <div class="nasabah-modal-backdrop" data-close-modal></div>

        <div class="nasabah-modal-panel">
            <div class="nasabah-modal-heading">
                <div>
                    <span class="nasabah-section-label">FORMULIR NASABAH</span>
                    <h2 id="modalTitle">Tambah Nasabah</h2>
                    <p id="modalDescription">Masukkan informasi nasabah baru.</p>
                </div>
                <button class="nasabah-close-btn" type="button" data-close-modal>×</button>
            </div>

            <form id="nasabahForm">
                <input type="hidden" id="nasabahId">

                <div class="nasabah-form-grid">
                    <label>
                        Kode Nasabah <span>*</span>
                        <input type="text" name="kode_nasabah" id="kodeNasabah"
                               placeholder="Contoh: NSB-001" required maxlength="255">
                    </label>

                    <label>
                        Nama Lengkap <span>*</span>
                        <input type="text" name="nama" id="namaNasabah"
                               placeholder="Nama lengkap nasabah" required maxlength="255">
                    </label>

                    <label class="full">
                        Alamat <span>*</span>
                        <textarea name="alamat" id="alamatNasabah"
                                  placeholder="Masukkan alamat lengkap nasabah"
                                  rows="3" required></textarea>
                    </label>

                    <label>
                        RT <span>*</span>
                        <select name="rt" id="rtNasabah" required>
                            <option value="">Pilih RT</option>
                            <option value="01">RT 01</option>
                            <option value="02">RT 02</option>
                            <option value="03">RT 03</option>
                            <option value="04">RT 04</option>
                        </select>
                    </label>

                    <label>
                        Nomor Telepon
                        <input type="text" name="no_telepon" id="teleponNasabah"
                               placeholder="08xxxxxxxxxx" maxlength="20">
                    </label>
                </div>

                <div class="nasabah-form-error" id="formError"></div>

                <div class="nasabah-modal-actions">
                    <button type="button" class="nasabah-secondary-btn" data-close-modal>
                        Batal
                    </button>
                    <button type="submit" class="nasabah-primary-btn" id="saveNasabahBtn">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div class="nasabah-modal" id="deleteModal" aria-hidden="true">
        <div class="nasabah-modal-backdrop" data-close-delete></div>

        <div class="nasabah-confirm-panel">
            <div class="nasabah-delete-icon">!</div>
            <h2>Hapus Data Nasabah?</h2>
            <p>
                Apakah kamu yakin ingin menghapus data
                <strong id="deleteNasabahName"></strong>?
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <div class="nasabah-modal-actions">
                <button type="button" class="nasabah-secondary-btn" data-close-delete>
                    Batal
                </button>
                <button type="button" class="nasabah-danger-btn" id="confirmDeleteBtn">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="nasabah-toast" id="nasabahToast" role="status"></div>

</body>
</html>
