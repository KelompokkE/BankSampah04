<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengelola - Bank Sampah RW 04</title>

        @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js'
    ])
</head>

<body>
    <div class="admin-scroll-progress" aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">EV</div>

        <a href="{{ route('admin.dashboard') }}" class="menu-item active">
            <span>⌂</span>Home
        </a>

        <a href="{{ route('admin.nasabah.index') }}" class="menu-item">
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
                <button type="submit" class="logout-icon" title="Logout">
                    ⇥
                </button>
            </form>
        </div>
    </aside>

    <!-- HERO -->
    <header class="hero">
        <div class="topbar">
            <div class="top-label">Area Pengelola</div>
            <div class="top-icon">♧</div>
            <div class="top-icon">♙</div>
        </div>

        <div class="hero-content">
            <div class="eyebrow">ADMINISTRATOR DASHBOARD</div>

            <h1>Bank Sampah</h1>
            <h2>RW 04 Cikokol</h2>

            <p>
                Selamat datang di halaman pengelola.
                Kelola data nasabah, pengumpulan, penimbangan,
                jenis sampah, dan laporan kegiatan dalam satu sistem.
            </p>

            <a href="#fitur" class="hero-button">
                Kelola Fitur →
            </a>
        </div>
    </header>

    <div class="wave"></div>

    <main>

        <!-- RINGKASAN -->
        <section class="content" id="ringkasan">
            <div class="section-heading">
                <h2>Ringkasan Dashboard</h2>
                <p>
                    Informasi aktivitas Bank Sampah RW 04 Cikokol.
                    Periode {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                    {{ $tahun }}.
                </p>
            </div>

            <div class="stats">

                <div class="stat-card" data-reveal-card>
                    <div class="stat-icon">♙</div>
                    <h3>Total Nasabah</h3>
                    <div class="stat-number">
                        {{ number_format($jumlahNasabah, 0, ',', '.') }}
                    </div>
                    <div class="stat-note">Data nasabah terdaftar</div>
                    <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                        <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                              fill="none" stroke="#42bd7a" stroke-width="2"/>
                    </svg>
                </div>

                <div class="stat-card" data-reveal-card>
                    <div class="stat-icon">♻</div>
                    <h3>Total Pengumpulan</h3>
                    <div class="stat-number">
                        {{ number_format($jumlahPengumpulan, 0, ',', '.') }}
                    </div>
                    <div class="stat-note">Seluruh transaksi pengumpulan</div>
                    <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                        <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                              fill="none" stroke="#42bd7a" stroke-width="2"/>
                    </svg>
                </div>

                <div class="stat-card" data-reveal-card>
                    <div class="stat-icon">⚖</div>
                    <h3>Berat Pengumpulan Bulan Ini</h3>
                    <div class="stat-number">
                        {{ number_format($rekap['pengumpulan']['total_berat'], 1, ',', '.') }} kg
                    </div>
                    <div class="stat-note">Hasil pengumpulan bulan ini</div>
                    <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                        <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                              fill="none" stroke="#42bd7a" stroke-width="2"/>
                    </svg>
                </div>

                <div class="stat-card" data-reveal-card>
                    <div class="stat-icon">▤</div>
                    <h3>Laporan Kegiatan</h3>
                    <div class="stat-number">
                        {{ number_format($jumlahLaporan, 0, ',', '.') }}
                    </div>
                    <div class="stat-note">Total laporan tersimpan</div>
                    <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                        <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                              fill="none" stroke="#42bd7a" stroke-width="2"/>
                    </svg>
                </div>

            </div>
        </section>

        <!-- MENU FITUR -->
        <section class="feature-section" id="fitur">
            <div class="feature-heading">
                <h2>Menu Pengelolaan</h2>
                <p>
                    Pilih menu berikut untuk mengakses dan mengelola
                    fitur Bank Sampah RW 04 Cikokol.
                </p>
            </div>

            <div class="feature-grid">

                <a href="{{ route('admin.nasabah.index') }}" class="feature-card" data-reveal-card>
                    <div class="feature-icon">♙</div>
                    <h3>Data Nasabah</h3>
                    <p>
                        Mengelola data warga yang terdaftar sebagai
                        nasabah Bank Sampah.
                    </p>
                    <span class="feature-link">Buka Data Nasabah →</span>
                </a>

                <a href="{{ route('admin.pengumpulan.index') }}" class="feature-card" data-reveal-card>
                    <div class="feature-icon">♻</div>
                    <h3>Pengumpulan Sampah</h3>
                    <p>
                        Mencatat dan mengelola transaksi pengumpulan
                        sampah dari nasabah.
                    </p>
                    <span class="feature-link">Buka Pengumpulan →</span>
                </a>

                <a href="{{ route('admin.jenis-sampah.index') }}" class="feature-card" data-reveal-card>
                    <div class="feature-icon">▦</div>
                    <h3>Jenis Sampah</h3>
                    <p>
                        Mengatur jenis sampah, harga per kilogram,
                        dan status keaktifan.
                    </p>
                    <span class="feature-link">Kelola Jenis Sampah →</span>
                </a>

                <a href="{{ route('admin.penimbangan.index') }}" class="feature-card" data-reveal-card>
                    <div class="feature-icon">⚖</div>
                    <h3>Penimbangan</h3>
                    <p>
                        Mencatat berat, harga, dan total nilai
                        hasil penimbangan sampah.
                    </p>
                    <span class="feature-link">Buka Penimbangan →</span>
                </a>

                <a href="{{ route('admin.laporan-kegiatan.index') }}" class="feature-card" data-reveal-card>
                    <div class="feature-icon">▤</div>
                    <h3>Laporan Kegiatan</h3>
                    <p>
                        Membuat, melihat, dan mengelola dokumentasi
                        kegiatan Bank Sampah.
                    </p>
                    <span class="feature-link">Buka Laporan Kegiatan →</span>
                </a>

                <a href="{{ route('admin.rekap-bulanan.index') }}" class="feature-card" data-reveal-card>
                    <div class="feature-icon">▣</div>
                    <h3>Rekap Bulanan</h3>
                    <p>
                        Melihat ringkasan pengumpulan dan penimbangan
                        berdasarkan bulan dan tahun.
                    </p>
                    <span class="feature-link">Lihat Rekap Bulanan →</span>
                </a>

                <a href="{{ route('admin.penyaluran.index') }}" class="feature-card" data-reveal-card>
                    <div class="feature-icon">♧</div>
                    <h3>Penyaluran Hasil</h3>
                    <p>
                        Mencatat dan mengelola penyaluran hasil Bank Sampah
                        untuk penerima manfaat.
                    </p>
                    <span class="feature-link">Kelola Penyaluran →</span>
                </a>

            </div>
        </section>

        <!-- INFORMASI -->
        <section class="info-section">
            <div class="info-box">
                <h3>Informasi Pengelola</h3>
                <p>
                    Dashboard ini digunakan untuk membantu pengelola
                    Bank Sampah RW 04 Cikokol dalam mengatur data
                    nasabah, aktivitas pengumpulan, jenis sampah,
                    penimbangan, dan laporan kegiatan.
                    Data ringkasan mengikuti informasi yang tersimpan
                    di dalam sistem.
                </p>
            </div>
        </section>

    </main>

    <footer>
        © {{ date('Y') }} Bank Sampah RW 04 Cikokol.
        Bersama menjaga lingkungan yang lebih bersih.
    </footer>

</body>
</html>
