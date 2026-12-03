<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123d2a">
    <title>Bank Sampah RW 04 Cikokol</title>
    @vite([
        'resources/css/dashboard-publik.css',
        'resources/js/dashboard-publik.js'
    ])
</head>
<body>
    <div class="scroll-progress" aria-hidden="true"></div>

    <aside class="sidebar" aria-label="Navigasi utama">
        <a href="#beranda" class="brand-mark" data-scroll-target="#beranda" aria-label="Beranda">BS<span>04</span></a>
        <nav class="side-nav">
            <a href="#beranda" class="menu-item active" data-scroll-target="#beranda" aria-label="Beranda">
                <span class="nav-icon">⌂</span><span class="nav-label">Beranda</span>
            </a>
            <a href="#kegiatan" class="menu-item" data-scroll-target="#kegiatan" aria-label="Kegiatan">
                <span class="nav-icon">▤</span><span class="nav-label">Kegiatan</span>
            </a>
            <a href="#rekap" class="menu-item" data-scroll-target="#rekap" aria-label="Rekap">
                <span class="nav-icon">▦</span><span class="nav-label">Rekap</span>
            </a>
            <a href="#penyaluran" class="menu-item" data-scroll-target="#penyaluran" aria-label="Penyaluran">
                <span class="nav-icon">♻</span><span class="nav-label">Penyaluran</span>
            </a>
            <a href="#lokasi" class="menu-item" data-scroll-target="#lokasi" aria-label="Lokasi">
                <span class="nav-icon">⌖</span><span class="nav-label">Lokasi</span>
            </a>
        </nav>
        <a href="{{ route('login') }}" class="sidebar-login" aria-label="Login pengelola">↗</a>
    </aside>

    <main class="dashboard-public">
        <header class="hero" id="beranda">
            <div class="hero-shade"></div>
            <div class="hero-topbar">
                <span class="eyebrow"><span class="live-dot"></span> BANK SAMPAH BERBASIS MASYARAKAT</span>
                <a href="{{ route('login') }}" class="login-link">Login Pengelola <span>↗</span></a>
            </div>

            <div class="hero-content" data-parallax>
                <p class="hero-kicker">RW 04 CIKOKOL</p>
                <h1>Lingkungan Bersih,<br><em>Hidup Lebih Baik.</em></h1>
                <p class="hero-description">
                    Bersama warga RW 04 Cikokol, kita mengelola sampah menjadi
                    sesuatu yang lebih bermanfaat bagi lingkungan dan masyarakat.
                </p>
                <div class="hero-actions">
                    <a href="#tentang" class="button button-light" data-scroll-target="#tentang">Kenali Kami <span>↓</span></a>
                    <a href="#kegiatan" class="button button-outline" data-scroll-target="#kegiatan">Lihat Kegiatan</a>
                </div>
            </div>

            <a href="https://maps.app.goo.gl/zEykF2QWLWLCUaBw9?g_st=aw"
               target="_blank" rel="noopener noreferrer" class="hero-location">
                <span class="location-thumb" aria-hidden="true"></span>
                <span class="location-copy"><small>KUNJUNGI KAMI</small><strong>Bank Sampah RW 04</strong><small>Cikokol · Tangerang</small></span>
                <span class="location-arrow">↗</span>
            </a>
            <div class="hero-bottom-note"><span>01</span><span class="note-line"></span><span>BERGERAK BERSAMA UNTUK BUMI</span></div>
        </header>

        <section class="intro-section" id="tentang">
            <div class="section-heading">
                <p class="section-kicker">TENTANG KAMI</p>
                <h2>Perubahan besar dimulai<br>dari <em>langkah sederhana.</em></h2>
            </div>
            <div class="intro-copy">
                <p>
                    Bank Sampah RW 04 Cikokol merupakan program pengelolaan sampah
                    berbasis masyarakat. Melalui pemilahan, pengumpulan, dan pengelolaan
                    yang lebih teratur, warga ikut menjaga kebersihan lingkungan sekaligus
                    menciptakan manfaat ekonomi dan sosial.
                </p>
                <a href="#rekap" class="text-link" data-scroll-target="#rekap">Lihat hasil pengelolaan <span>→</span></a>
            </div>
        </section>

        <section class="stats-section" aria-labelledby="stats-title">
            <div class="stats-heading">
                <div>
                    <p class="section-kicker section-kicker-light">ANGKA BULAN INI</p>
                    <h2 id="stats-title">Dampak yang sudah<br><em>kita hasilkan.</em></h2>
                </div>
                <span class="period-pill">{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</span>
            </div>
            <div class="stats-grid">
                <article class="stat-card">
                    <span class="stat-icon">↗</span>
                    <p>Total Berat Sampah</p>
                    <strong>{{ number_format($rekap['pengumpulan']['total_berat'], 1, ',', '.') }}<small> kg</small></strong>
                    <span class="stat-caption">Berat sampah terkumpul</span>
                </article>
                <article class="stat-card">
                    <span class="stat-icon">◇</span>
                    <p>Nilai Penimbangan</p>
                    <strong><small>Rp</small> {{ number_format($rekap['penimbangan']['total_nilai'], 0, ',', '.') }}</strong>
                    <span class="stat-caption">Total nilai hasil penimbangan</span>
                </article>
                <article class="stat-card">
                    <span class="stat-icon">♡</span>
                    <p>Dana Tersalurkan</p>
                    <strong><small>Rp</small> {{ number_format($rekap['penyaluran']['total_dana'], 0, ',', '.') }}</strong>
                    <span class="stat-caption">Total dana yang disalurkan</span>
                </article>
                <article class="stat-card">
                    <span class="stat-icon">▤</span>
                    <p>Laporan Kegiatan</p>
                    <strong>{{ number_format($jumlahLaporan, 0, ',', '.') }}</strong>
                    <span class="stat-caption">Laporan yang tercatat</span>
                </article>
            </div>
        </section>

        <section class="content-section reports-section" id="kegiatan">
            <div class="section-topline">
                <div>
                    <p class="section-kicker">CERITA DARI LAPANGAN</p>
                    <h2>Aktivitas <em>terbaru.</em></h2>
                    <p class="section-description">Dokumentasi kegiatan dan perkembangan Bank Sampah RW 04 Cikokol.</p>
                </div>
                <div class="carousel-controls" aria-label="Kontrol laporan kegiatan">
                    <button type="button" class="carousel-button" data-carousel-prev aria-label="Laporan sebelumnya">←</button>
                    <button type="button" class="carousel-button" data-carousel-next aria-label="Laporan berikutnya">→</button>
                </div>
            </div>

            @if($laporanTerbaru->isNotEmpty())
                <div class="report-carousel" data-report-carousel>
                    @foreach($laporanTerbaru as $laporan)
                        <article class="report-card">
                            <div class="report-image">
                                @if($laporan->foto)
                                    <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Dokumentasi laporan kegiatan tanggal {{ $laporan->tanggal?->format('d-m-Y') }}" loading="lazy">
                                @else
                                    <div class="report-image-placeholder">
                                        <span>♻</span>
                                        <small>DOKUMENTASI KEGIATAN</small>
                                    </div>
                                @endif
                                <span class="report-week">MINGGU {{ $laporan->minggu }}</span>
                            </div>
                            <div class="report-body">
                                <p class="report-date">{{ $laporan->tanggal?->translatedFormat('d F Y') }}</p>
                                <p class="report-description">{{ $laporan->deskripsi }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span>▤</span>
                    <h3>Belum ada laporan kegiatan</h3>
                    <p>Dokumentasi kegiatan akan ditampilkan di bagian ini setelah pengelola menambahkan laporan.</p>
                </div>
            @endif
        </section>

        <section class="recap-section" id="rekap">
            <div class="recap-intro">
                <p class="section-kicker section-kicker-light">TRANSPARANSI PENGELOLAAN</p>
                <h2>Rekap bulanan,<br><em>terbuka untuk warga.</em></h2>
                <p>Ringkasan data pengumpulan, penimbangan, dan penyaluran pada bulan {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}.</p>
            </div>
            <div class="recap-panels">
                <article class="recap-panel">
                    <div class="recap-panel-head"><span>01 / PENGUMPULAN</span><strong>{{ number_format($rekap['pengumpulan']['total_berat'], 1, ',', '.') }} kg</strong></div>
                    <p>Total berat sampah terkumpul</p>
                    @forelse($rekap['pengumpulan']['rincian'] as $item)
                        <div class="breakdown-row"><span>{{ $item->nama }}</span><strong>{{ number_format((float) $item->total_berat, 1, ',', '.') }} kg</strong></div>
                    @empty
                        <div class="breakdown-empty">Belum ada data pengumpulan pada bulan ini.</div>
                    @endforelse
                </article>
                <article class="recap-panel">
                    <div class="recap-panel-head"><span>02 / PENIMBANGAN</span><strong>Rp {{ number_format($rekap['penimbangan']['total_nilai'], 0, ',', '.') }}</strong></div>
                    <p>Total nilai hasil penimbangan</p>
                    @forelse($rekap['penimbangan']['rincian'] as $item)
                        <div class="breakdown-row"><span>{{ $item->nama }}</span><strong>{{ number_format((float) $item->total_berat, 1, ',', '.') }} kg</strong></div>
                    @empty
                        <div class="breakdown-empty">Belum ada data penimbangan pada bulan ini.</div>
                    @endforelse
                </article>
            </div>
        </section>

        <section class="content-section distribution-section" id="penyaluran">
            <div class="section-topline">
                <div>
                    <p class="section-kicker">MANFAAT UNTUK SESAMA</p>
                    <h2>Penyaluran <em>hasil.</em></h2>
                    <p class="section-description">Ringkasan penyaluran dana berdasarkan kategori penerima. Privasi penerima tetap kami jaga.</p>
                </div>
                <div class="distribution-total">
                    <small>TOTAL BULAN INI</small>
                    <strong>Rp {{ number_format($rekap['penyaluran']['total_dana'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="distribution-grid">
                @forelse($rekap['penyaluran']['rincian'] as $item)
                    <article class="distribution-card">
                        <span class="distribution-symbol">♡</span>
                        <div><p>{{ $item->kategori }}</p><strong>Rp {{ number_format((float) $item->total_dana, 0, ',', '.') }}</strong><small>{{ $item->jumlah_transaksi }} transaksi</small></div>
                    </article>
                @empty
                    <div class="empty-state compact-empty">
                        <span>♡</span>
                        <h3>Belum ada penyaluran bulan ini</h3>
                        <p>Informasi penyaluran akan muncul setelah transaksi dicatat oleh pengelola.</p>
                    </div>
                @endforelse
            </div>

            @if($penyaluranTerbaru->isNotEmpty())
                <div class="recent-distributions">
                    <h3>Penyaluran terbaru</h3>
                    <div class="distribution-list">
                        @foreach($penyaluranTerbaru as $item)
                            <div class="distribution-list-row">
                                <span class="distribution-list-icon">↗</span>
                                <div class="distribution-list-copy"><strong>{{ $item->kategori }}</strong><small>{{ $item->tanggal_penyaluran?->translatedFormat('d F Y') }}</small></div>
                                <strong class="distribution-amount">Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <section class="location-section" id="lokasi">
            <div class="location-photo" role="img" aria-label="Foto lokasi Bank Sampah RW 04 Cikokol"></div>
            <div class="location-content">
                <p class="section-kicker">TEMUKAN KAMI</p>
                <h2>Mulai dari lingkungan<br><em>kita sendiri.</em></h2>
                <p>Bank Sampah RW 04 Cikokol, Tangerang. Mari ikut berpartisipasi menjaga lingkungan yang lebih bersih dan berkelanjutan.</p>
                <a href="https://maps.app.goo.gl/zEykF2QWLWLCUaBw9?g_st=aw" target="_blank" rel="noopener noreferrer" class="button button-green">Buka Google Maps <span>↗</span></a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <a href="#beranda" data-scroll-target="#beranda" class="footer-brand">BANK SAMPAH <span>RW 04 CIKOKOL</span></a>
        <p>© {{ date('Y') }} Bank Sampah RW 04 Cikokol. Bersama menjaga lingkungan yang lebih bersih.</p>
        <a href="{{ route('login') }}" class="footer-login">Login Pengelola ↗</a>
    </footer>
</body>
</html>
