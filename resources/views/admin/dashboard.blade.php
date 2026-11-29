<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengelola - Bank Sampah RW 04</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #082c1d;
            color: white;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* SIDEBAR - KONSEP SAMA DENGAN DASHBOARD PUBLIK */
        .sidebar {
            position: fixed;
            top: 12px;
            left: 12px;
            width: 70px;
            height: calc(100vh - 24px);
            background: white;
            border-radius: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 13px 5px;
            gap: 13px;
            z-index: 100;
            box-shadow: 0 5px 20px #0003;
        }

        .logo {
            font-size: 17px;
            font-weight: bold;
            color: #16834a;
            margin-bottom: 12px;
        }

        .menu-item {
            width: 54px;
            min-height: 48px;
            border-radius: 12px;
            color: #245c49;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 9px;
            font-weight: bold;
            transition: .2s;
            text-align: center;
        }

        .menu-item span {
            font-size: 20px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #126b45;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .logout-icon {
            border: none;
            background: #fff0ed;
            color: #c34b3e;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 20px;
        }

        .logout-icon:hover {
            background: #c34b3e;
            color: white;
        }

        /* HERO */
        .hero {
            min-height: 340px;
            padding: 55px 35px 65px 110px;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(90deg, #071b13ed, #071b1380),
                url('/images/hero-bank-sampah.jpg') center/cover no-repeat,
                linear-gradient(135deg, #315c43, #102e20);
        }

        .topbar {
            position: absolute;
            top: 20px;
            right: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-label {
            background: white;
            color: #245c49;
            padding: 10px 17px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
        }

        .top-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: white;
            color: #174b34;
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .hero-content {
            max-width: 560px;
            padding-top: 15px;
        }

        .hero-content .eyebrow {
            color: #65e49c;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .hero-content h1 {
            color: #65e49c;
            font-size: 36px;
            margin-bottom: 8px;
        }

        .hero-content h2 {
            font-size: 31px;
            margin-bottom: 17px;
        }

        .hero-content p {
            font-size: 14px;
            line-height: 1.8;
            color: #e0eee5;
            max-width: 460px;
        }

        .hero-button {
            display: inline-block;
            margin-top: 22px;
            background: white;
            color: #164d36;
            padding: 11px 25px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
        }

        .hero-button:hover {
            background: #b5e77d;
        }

        /* WAVE */
        .wave {
            height: 65px;
            margin-top: -35px;
            position: relative;
            z-index: 2;
            background: #082c1d;
            border-top: 15px solid white;
            border-radius: 50% 50% 0 0 / 65% 65% 0 0;
            transform: scaleX(1.1);
        }

        /* CONTENT */
        .content {
            padding: 15px 5% 60px 110px;
            background: linear-gradient(120deg, #0a422c, #061e14);
            min-height: 400px;
        }

        .section-heading {
            margin-bottom: 22px;
        }

        .section-heading h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .section-heading p {
            color: #c7ded0;
            font-size: 13px;
            line-height: 1.7;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: #03180f;
            border: 1px solid #194d36;
            border-radius: 17px;
            padding: 20px 15px;
            min-height: 145px;
            box-shadow: 0 5px 15px #0003;
        }

        .stat-icon {
            font-size: 21px;
            margin-bottom: 12px;
        }

        .stat-card h3 {
            font-size: 11px;
            color: #b9d4c3;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 23px;
            font-weight: bold;
            color: white;
        }

        .stat-note {
            font-size: 10px;
            color: #76d69b;
            margin-top: 9px;
        }

        .chart-line {
            width: 100%;
            height: 18px;
            margin-top: 8px;
        }

        /* QUICK MENU */
        .feature-section {
            padding: 55px 6% 65px 110px;
            background: #f5faf6;
            color: #183e2d;
        }

        .feature-heading {
            margin-bottom: 25px;
        }

        .feature-heading h2 {
            font-size: 23px;
            margin-bottom: 9px;
            color: #164d36;
        }

        .feature-heading p {
            font-size: 13px;
            line-height: 1.7;
            color: #687b6e;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .feature-card {
            background: white;
            border: 1px solid #e4eee6;
            border-radius: 17px;
            padding: 23px;
            box-shadow: 0 4px 15px #0000000b;
            transition: .2s;
            display: block;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px #174b3418;
            border-color: #a9d6b5;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background: #e7f5e9;
            color: #16834a;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 23px;
            margin-bottom: 17px;
        }

        .feature-card h3 {
            color: #126b45;
            font-size: 15px;
            margin-bottom: 9px;
        }

        .feature-card p {
            color: #718075;
            font-size: 12px;
            line-height: 1.7;
            min-height: 42px;
        }

        .feature-link {
            display: inline-block;
            margin-top: 17px;
            color: #16834a;
            font-size: 12px;
            font-weight: bold;
        }

        .feature-card.disabled {
            background: #f0f3f0;
            border-style: dashed;
            cursor: not-allowed;
            opacity: .8;
        }

        .feature-card.disabled .feature-icon {
            background: #e1e7e2;
            color: #829087;
        }

        .feature-card.disabled h3 {
            color: #687b6e;
        }

        .feature-card.disabled .feature-link {
            color: #87938a;
        }

        /* INFORMATION */
        .info-section {
            padding: 48px 6% 55px 110px;
            background: #eaf3ec;
            color: #183e2d;
        }

        .info-box {
            background: white;
            border-radius: 17px;
            padding: 25px;
            border-left: 5px solid #16834a;
        }

        .info-box h3 {
            color: #126b45;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .info-box p {
            color: #65776b;
            font-size: 12px;
            line-height: 1.8;
        }

        footer {
            background: #041b11;
            color: #c7d8cd;
            text-align: center;
            padding: 24px;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 950px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .feature-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                top: auto;
                bottom: 10px;
                left: 50%;
                transform: translateX(-50%);
                width: calc(100% - 20px);
                height: 67px;
                flex-direction: row;
                justify-content: space-around;
                padding: 5px;
                gap: 2px;
            }

            .logo,
            .sidebar-bottom {
                display: none;
            }

            .menu-item {
                width: 55px;
                min-height: 48px;
            }

            .hero {
                padding: 100px 22px 70px;
                min-height: 420px;
            }

            .hero-content h1 {
                font-size: 29px;
            }

            .hero-content h2 {
                font-size: 25px;
            }

            .topbar {
                top: 18px;
                right: 18px;
            }

            .content {
                padding: 25px 20px 40px;
            }

            .feature-section,
            .info-section {
                padding: 40px 20px 100px;
            }
        }

        @media (max-width: 480px) {
            .stats,
            .feature-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                min-height: 125px;
            }

            .hero-content h1 {
                font-size: 26px;
            }

            .hero-content h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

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

                <div class="stat-card">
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

                <div class="stat-card">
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

                <div class="stat-card">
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

                <div class="stat-card">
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

                <a href="{{ route('admin.nasabah.index') }}" class="feature-card">
                    <div class="feature-icon">♙</div>
                    <h3>Data Nasabah</h3>
                    <p>
                        Mengelola data warga yang terdaftar sebagai
                        nasabah Bank Sampah.
                    </p>
                    <span class="feature-link">Buka Data Nasabah →</span>
                </a>

                <a href="{{ route('admin.pengumpulan.index') }}" class="feature-card">
                    <div class="feature-icon">♻</div>
                    <h3>Pengumpulan Sampah</h3>
                    <p>
                        Mencatat dan mengelola transaksi pengumpulan
                        sampah dari nasabah.
                    </p>
                    <span class="feature-link">Buka Pengumpulan →</span>
                </a>

                <a href="{{ route('admin.jenis-sampah.index') }}" class="feature-card">
                    <div class="feature-icon">▦</div>
                    <h3>Jenis Sampah</h3>
                    <p>
                        Mengatur jenis sampah, harga per kilogram,
                        dan status keaktifan.
                    </p>
                    <span class="feature-link">Kelola Jenis Sampah →</span>
                </a>

                <a href="{{ route('admin.penimbangan.index') }}" class="feature-card">
                    <div class="feature-icon">⚖</div>
                    <h3>Penimbangan</h3>
                    <p>
                        Mencatat berat, harga, dan total nilai
                        hasil penimbangan sampah.
                    </p>
                    <span class="feature-link">Buka Penimbangan →</span>
                </a>

                <a href="{{ route('admin.laporan-kegiatan.index') }}" class="feature-card">
                    <div class="feature-icon">▤</div>
                    <h3>Laporan Kegiatan</h3>
                    <p>
                        Membuat, melihat, dan mengelola dokumentasi
                        kegiatan Bank Sampah.
                    </p>
                    <span class="feature-link">Buka Laporan Kegiatan →</span>
                </a>

                <a href="{{ route('admin.rekap-bulanan.index') }}" class="feature-card">
                    <div class="feature-icon">▣</div>
                    <h3>Rekap Bulanan</h3>
                    <p>
                        Melihat ringkasan pengumpulan dan penimbangan
                        berdasarkan bulan dan tahun.
                    </p>
                    <span class="feature-link">Lihat Rekap Bulanan →</span>
                </a>

                <div class="feature-card disabled">
                    <div class="feature-icon">♧</div>
                    <h3>Penyaluran Hasil</h3>
                    <p>
                        Fitur pengelolaan penyaluran hasil Bank Sampah
                        masih dalam tahap pengembangan.
                    </p>
                    <span class="feature-link">Segera Hadir</span>
                </div>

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
