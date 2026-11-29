<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sampah RW 04 Cikokol</title>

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

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 12px;
            left: 12px;
            width: 66px;
            height: calc(100vh - 24px);
            background: white;
            border-radius: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 12px 5px;
            gap: 15px;
            z-index: 100;
            box-shadow: 0 5px 20px #0003;
        }

        .logo {
            font-size: 17px;
            font-weight: bold;
            color: #16834a;
            margin-bottom: 8px;
        }

        .menu-item {
            width: 46px;
            min-height: 45px;
            border-radius: 12px;
            color: #245c49;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 10px;
            font-weight: bold;
            transition: .2s;
        }

        .menu-item span {
            font-size: 20px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #126b45;
            color: white;
        }

        /* HERO */
        .hero {
            min-height: 350px;
            padding: 55px 35px 65px 90px;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(90deg, #071b13e8, #071b1380),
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

        .search {
            background: white;
            color: #555;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 12px;
        }

        .top-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: white;
            color: #174b34;
            display: grid;
            place-items: center;
        }

        .hero-content {
            max-width: 460px;
            padding-top: 10px;
        }

        .hero-content h1 {
            color: #65e49c;
            font-size: 37px;
            margin-bottom: 8px;
        }

        .hero-content h2 {
            font-size: 34px;
            margin-bottom: 20px;
        }

        .hero-content p {
            font-size: 17px;
            line-height: 1.5;
            margin-bottom: 22px;
            max-width: 360px;
        }

        .about-button {
            display: inline-block;
            background: white;
            color: #164d36;
            padding: 11px 30px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
        }

        /* LOCATION CARD */
        .location-card {
            position: absolute;
            right: 35px;
            top: 112px;
            width: 195px;
            height: 118px;
            border: 4px solid white;
            border-radius: 20px;
            overflow: hidden;
            background:
                linear-gradient(#0005, #0008),
                url('/images/lokasi-bank-sampah.jpeg') center/cover no-repeat,
                #456b53;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px;
        }

        .location-label {
            background: #ffffffb8;
            color: #173c2b;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 10px;
            width: fit-content;
        }

        .location-link {
            align-self: flex-end;
            background: white;
            color: #174b34;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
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
            padding: 15px 6% 65px 90px;
            background: linear-gradient(120deg, #0a422c, #061e14);
            min-height: 390px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 45px;
            align-items: center;
        }

        .about h2 {
            font-size: 22px;
            margin-bottom: 15px;
        }

        .about p {
            font-size: 13px;
            line-height: 1.9;
            color: #d4e5da;
        }

        .learn-button {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 25px;
            border-radius: 25px;
            background: white;
            color: #174b34;
            font-size: 12px;
            font-weight: bold;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .stat-card {
            background: #03180f;
            border: 1px solid #194d36;
            border-radius: 18px;
            padding: 18px 12px 12px;
            text-align: center;
            min-height: 125px;
            box-shadow: 0 5px 15px #0003;
        }

        .stat-card h3 {
            font-size: 12px;
            margin-bottom: 10px;
        }

        .stat-number {
            font-size: 22px;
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
            height: 22px;
            margin-top: 8px;
        }

        /* SECTIONS */
        .extra-section {
            padding: 55px 7% 55px 90px;
            background: #f5faf6;
            color: #183e2d;
        }

        .extra-section h2 {
            margin-bottom: 15px;
        }

        .extra-section p {
            line-height: 1.8;
            color: #53675b;
        }

        .section-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-top: 25px;
        }

        .info-card {
            background: white;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 3px 12px #0000000c;
        }

        .info-card h3 {
            margin-bottom: 10px;
            color: #126b45;
        }

        .info-link {
            display: inline-block;
            margin-top: 15px;
            color: #16834a;
            font-weight: bold;
        }

        footer {
            background: #041b11;
            color: #c7d8cd;
            text-align: center;
            padding: 25px;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 750px) {
            .sidebar {
                top: auto;
                bottom: 10px;
                left: 50%;
                transform: translateX(-50%);
                width: calc(100% - 20px);
                height: 65px;
                flex-direction: row;
                justify-content: space-around;
                padding: 5px;
            }

            .logo {
                display: none;
            }

            .menu-item {
                width: 55px;
                min-height: 48px;
            }

            .hero {
                padding: 100px 22px 70px;
                min-height: 480px;
            }

            .hero-content h1 {
                font-size: 29px;
            }

            .hero-content h2 {
                font-size: 25px;
            }

            .hero-content p {
                font-size: 14px;
            }

            .topbar {
                top: 18px;
                right: 18px;
            }

            .location-card {
                top: auto;
                bottom: 30px;
                right: 22px;
                width: 155px;
                height: 95px;
            }

            .content {
                padding: 25px 20px 40px;
            }

            .content-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .extra-section {
                padding: 40px 20px 100px;
            }
        }

        @media (max-width: 420px) {
            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 14px 8px;
            }

            .stat-number {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">EV</div>

        <a href="#" class="menu-item active">
            <span>⌂</span>Home
        </a>

        <a href="#kegiatan" class="menu-item">
            <span>▤</span>Reports
        </a>

        <a href="#rekap" class="menu-item">
            <span>▣</span>Recap
        </a>

        <a href="#penyaluran" class="menu-item">
            <span>♻</span>Pay out
        </a>
    </aside>

    <header class="hero">
        <div class="topbar">
            <div class="search">⌕ &nbsp; Search...</div>
            <div class="top-icon">♧</div>
            <a href="{{ route('login') }}" class="top-icon">♙</a>
        </div>

        <div class="hero-content">
            <h1>Bank Sampah</h1>
            <h2>RW 04 Cikokol</h2>

            <p>
                Bersama menjaga lingkungan, menuju masa depan
                yang lebih bersih dan berkelanjutan.
            </p>

            <a href="#tentang" class="about-button">About Us</a>
        </div>

        <div class="location-card">
            <span class="location-label">● Location</span>

            <a
                href="https://maps.app.goo.gl/zEykF2QWLWLCUaBw9?g_st=aw"
                target="_blank"
                rel="noopener noreferrer"
                class="location-link"
                aria-label="Lihat lokasi di Google Maps">
                ➜
            </a>
        </div>
    </header>

    <div class="wave"></div>

    <main>
        <section class="content" id="tentang">
            <div class="content-grid">

                <div class="about">
                    <h2>Tentang Bank Sampah RW 04 Cikokol</h2>

                    <p>
                        Bank Sampah RW 04 Cikokol adalah program pengelolaan
                        sampah berbasis masyarakat yang bertujuan untuk
                        mengurangi volume sampah, meningkatkan kesadaran
                        lingkungan serta memberikan manfaat ekonomi dan
                        sosial bagi warga.
                    </p>

                    <a href="#informasi" class="learn-button">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="stats">

                    <div class="stat-card">
                        <h3>Total Berat Sampah</h3>

                        <div class="stat-number">
                            {{ number_format($rekap['pengumpulan']['total_berat'], 1, ',', '.') }} kg
                        </div>

                        <div class="stat-note">Bulan {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</div>

                        <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                            <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                                  fill="none" stroke="#42bd7a" stroke-width="2"/>
                        </svg>
                    </div>

                    <div class="stat-card">
                        <h3>Nilai Penimbangan</h3>

                        <div class="stat-number">
                            Rp {{ number_format($rekap['penimbangan']['total_nilai'], 0, ',', '.') }}
                        </div>

                        <div class="stat-note">Bulan ini</div>

                        <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                            <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                                  fill="none" stroke="#42bd7a" stroke-width="2"/>
                        </svg>
                    </div>

                    <div class="stat-card">
                        <h3>Dana Tersalurkan</h3>
                        <div class="stat-number">Belum tersedia</div>
                        <div class="stat-note">Menunggu data penyaluran</div>

                        <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                            <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                                  fill="none" stroke="#42bd7a" stroke-width="2"/>
                        </svg>
                    </div>

                    <div class="stat-card">
                        <h3>Jumlah Laporan</h3>

                        <div class="stat-number">
                            {{ $jumlahLaporan }}
                        </div>

                        <div class="stat-note">Total laporan kegiatan</div>

                        <svg class="chart-line" viewBox="0 0 200 25" preserveAspectRatio="none">
                            <path d="M0 18 Q15 2 30 18 T60 18 T90 18 T120 18 T150 18 T180 18 T200 18"
                                  fill="none" stroke="#42bd7a" stroke-width="2"/>
                        </svg>
                    </div>

                </div>
            </div>
        </section>

        <section class="extra-section" id="informasi">
            <h2>Informasi Bank Sampah</h2>
            <p>
                Temukan informasi mengenai kegiatan, pengelolaan,
                dan hasil program Bank Sampah RW 04 Cikokol.
            </p>

            <div class="section-grid">
                <div class="info-card" id="kegiatan">
                    <h3>Laporan Kegiatan</h3>
                    <p>Informasi kegiatan kebersihan dan pengelolaan lingkungan.</p>
                    <a href="#kegiatan" class="info-link">
    Lihat Informasi Kegiatan →
</a>
                </div>

                <div class="info-card" id="rekap">
                    <h3>Rekap Bulanan</h3>
                    <p>Ringkasan hasil pengumpulan dan penimbangan sampah.</p>
                    <p class="info-link">Rekap bulan {{ $bulan }}/{{ $tahun }}</p>
                </div>

                <div class="info-card" id="penyaluran">
                    <h3>Penyaluran Hasil</h3>
                    <p>Informasi penyaluran hasil pengelolaan bank sampah.</p>
                    <span class="info-link">Informasi segera tersedia</span>
                </div>
            </div>
        </section>
    </main>

    <footer>
        © {{ date('Y') }} Bank Sampah RW 04 Cikokol.
        Bersama menjaga lingkungan yang lebih bersih.
    </footer>

</body>
</html>
