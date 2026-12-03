<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rekap Bulanan - Bank Sampah RW 04</title>

    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/rekap-bulanan.css',
        'resources/js/rekap-bulanan.js'
    ])
</head>
<body class="rekap-page">

@php
    $daftarBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $namaBulan = $daftarBulan[$bulan] ?? 'Bulan';
    $periode = $namaBulan . ' ' . $tahun;
@endphp

<div class="admin-scroll-progress"></div>

<aside class="sidebar">
    <div class="logo">EV</div>

    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <span>⌂</span>Home
    </a>

    <a href="{{ route('admin.nasabah.index') }}" class="menu-item">
        <span>♙</span>Nasabah
    </a>

    <a href="{{ route('admin.jenis-sampah.index') }}" class="menu-item">
        <span>♻</span>Jenis Sampah
    </a>

    <a href="{{ route('admin.pengumpulan.index') }}" class="menu-item">
        <span>♻</span>Kumpul
    </a>

    <a href="{{ route('admin.penimbangan.index') }}" class="menu-item">
        <span>⚖</span>Timbang
    </a>

    <a href="{{ route('admin.rekap-bulanan.index') }}" class="menu-item active">
        <span>▣</span>Rekap
    </a>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-icon" title="Keluar">⇥</button>
        </form>
    </div>
</aside>

<main class="rekap-main">

    <header class="rekap-topbar">
        <div>
            <span class="rekap-breadcrumb">Dashboard / Rekap Bulanan</span>
            <p class="rekap-topbar-caption">Pusat informasi dan transparansi pengelolaan</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="rekap-back-link">
            <span>←</span> Dashboard
        </a>
    </header>

    <section class="rekap-hero" data-rekap-reveal>
        <div class="rekap-hero-content">
            <span class="rekap-eyebrow">LAPORAN PENGELOLAAN</span>
            <h1>Rekap Bulanan</h1>
            <p>
                Pantau hasil pengumpulan, penimbangan, dan penyaluran
                Bank Sampah RW 04 dalam satu ringkasan.
            </p>

            <div class="rekap-period">
                <span class="rekap-period-icon">▦</span>
                <span>Periode laporan</span>
                <strong>{{ $periode }}</strong>
            </div>
        </div>

        <div class="rekap-hero-decoration" aria-hidden="true">
            <div class="rekap-decoration-circle circle-one"></div>
            <div class="rekap-decoration-circle circle-two"></div>
            <div class="rekap-decoration-icon">▣</div>
            <span class="rekap-decoration-leaf leaf-one">✳</span>
            <span class="rekap-decoration-leaf leaf-two">✳</span>
        </div>
    </section>

    <section class="rekap-filter-section" data-rekap-reveal>
        <div class="rekap-filter-heading">
            <div class="rekap-section-icon">⌕</div>
            <div>
                <h2>Pilih Periode Rekap</h2>
                <p>Tentukan bulan dan tahun untuk melihat laporan.</p>
            </div>
        </div>

        <form method="GET"
              action="{{ route('admin.rekap-bulanan.index') }}"
              class="rekap-filter-form">

            <div class="rekap-field">
                <label for="bulan">Bulan</label>
                <select name="bulan" id="bulan">
                    @foreach ($daftarBulan as $nomor => $nama)
                        <option value="{{ $nomor }}" {{ (int) $bulan === $nomor ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="rekap-field">
                <label for="tahun">Tahun</label>
                <input
                    type="number"
                    name="tahun"
                    id="tahun"
                    value="{{ $tahun }}"
                    min="2000"
                    max="2100"
                    required
                >
            </div>

            <button type="submit" class="rekap-filter-button">
                <span>⌕</span> Tampilkan Rekap
            </button>

            <button type="button" class="rekap-print-button" id="printRekapBtn">
                <span>▤</span> Cetak Laporan
            </button>
        </form>
    </section>

    <section class="rekap-summary-section">
        <div class="rekap-section-heading" data-rekap-reveal>
            <div>
                <span class="rekap-section-kicker">RINGKASAN UTAMA</span>
                <h2>Hasil Pengelolaan Bulan Ini</h2>
                <p>Ringkasan otomatis berdasarkan data transaksi periode {{ $periode }}.</p>
            </div>
            <span class="rekap-live-label"><i></i> Data otomatis</span>
        </div>

        <div class="rekap-summary-grid">

            <article class="rekap-summary-card collection-card" data-rekap-reveal>
                <div class="rekap-card-top">
                    <div class="rekap-card-icon">♻</div>
                    <span class="rekap-card-index">01</span>
                </div>
                <p class="rekap-card-label">Total Pengumpulan</p>
                <h3>{{ number_format($rekap['pengumpulan']['total_berat'], 2, ',', '.') }} <small>kg</small></h3>
                <div class="rekap-card-foot">
                    <span>{{ number_format($rekap['pengumpulan']['jumlah_transaksi']) }} transaksi</span>
                    <span class="rekap-card-arrow">↗</span>
                </div>
            </article>

            <article class="rekap-summary-card weighing-card" data-rekap-reveal>
                <div class="rekap-card-top">
                    <div class="rekap-card-icon">⚖</div>
                    <span class="rekap-card-index">02</span>
                </div>
                <p class="rekap-card-label">Total Penimbangan</p>
                <h3>{{ number_format($rekap['penimbangan']['total_berat'], 2, ',', '.') }} <small>kg</small></h3>
                <div class="rekap-card-foot">
                    <span>{{ number_format($rekap['penimbangan']['jumlah_transaksi']) }} transaksi</span>
                    <span class="rekap-card-arrow">↗</span>
                </div>
            </article>

            <article class="rekap-summary-card value-card" data-rekap-reveal>
                <div class="rekap-card-top">
                    <div class="rekap-card-icon">◇</div>
                    <span class="rekap-card-index">03</span>
                </div>
                <p class="rekap-card-label">Nilai Hasil Penimbangan</p>
                <h3 class="rekap-currency">Rp {{ number_format($rekap['penimbangan']['total_nilai'], 0, ',', '.') }}</h3>
                <div class="rekap-card-foot">
                    <span>Nilai berdasarkan harga penimbangan</span>
                    <span class="rekap-card-arrow">↗</span>
                </div>
            </article>

            <article class="rekap-summary-card distribution-card" data-rekap-reveal>
                <div class="rekap-card-top">
                    <div class="rekap-card-icon">♡</div>
                    <span class="rekap-card-index">04</span>
                </div>
                <p class="rekap-card-label">Dana Tersalurkan</p>
                <h3 class="rekap-currency">Rp {{ number_format($rekap['penyaluran']['total_dana'], 0, ',', '.') }}</h3>
                <div class="rekap-card-foot">
                    <span>{{ number_format($rekap['penyaluran']['jumlah_penerima']) }} penerima</span>
                    <span class="rekap-card-arrow">↗</span>
                </div>
            </article>

        </div>
    </section>

    <section class="rekap-detail-section">
        <div class="rekap-section-heading" data-rekap-reveal>
            <div>
                <span class="rekap-section-kicker">RINCIAN DATA</span>
                <h2>Detail Pengelolaan</h2>
                <p>Informasi lebih lengkap dari setiap kegiatan pengelolaan sampah.</p>
            </div>
        </div>

        {{-- RINCIAN PENGUMPULAN --}}
        <article class="rekap-data-panel" data-rekap-reveal>
            <div class="rekap-panel-heading">
                <div class="rekap-panel-title">
                    <div class="rekap-panel-icon collection-icon">♻</div>
                    <div>
                        <span class="rekap-panel-kicker">BAGIAN 01</span>
                        <h3>Rincian Pengumpulan</h3>
                        <p>Berat sampah yang dikumpulkan dari rumah warga.</p>
                    </div>
                </div>
                <div class="rekap-panel-total">
                    <strong>{{ number_format($rekap['pengumpulan']['total_berat'], 2, ',', '.') }} kg</strong>
                    <span>Total berat</span>
                </div>
            </div>

            <div class="rekap-table-wrap">
                <table class="rekap-table">
                    <thead>
                        <tr>
                            <th width="70">No.</th>
                            <th>Jenis Sampah</th>
                            <th class="text-right">Total Berat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekap['pengumpulan']['rincian'] as $index => $item)
                            <tr>
                                <td><span class="rekap-row-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <div class="rekap-type-cell">
                                        <span class="rekap-type-dot"></span>
                                        <strong>{{ $item->nama }}</strong>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <strong class="rekap-table-value">
                                        {{ number_format((float) $item->total_berat, 2, ',', '.') }} kg
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="rekap-empty">
                                        <span>♻</span>
                                        <strong>Belum ada data pengumpulan</strong>
                                        <p>Data pengumpulan untuk periode {{ $periode }} belum tersedia.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        {{-- RINCIAN PENIMBANGAN --}}
        <article class="rekap-data-panel" data-rekap-reveal>
            <div class="rekap-panel-heading">
                <div class="rekap-panel-title">
                    <div class="rekap-panel-icon weighing-icon">⚖</div>
                    <div>
                        <span class="rekap-panel-kicker">BAGIAN 02</span>
                        <h3>Rincian Penimbangan</h3>
                        <p>Hasil penimbangan sampah setelah proses pemilahan.</p>
                    </div>
                </div>
                <div class="rekap-panel-total">
                    <strong>{{ number_format($rekap['penimbangan']['total_berat'], 2, ',', '.') }} kg</strong>
                    <span>Total berat</span>
                </div>
            </div>

            <div class="rekap-table-wrap">
                <table class="rekap-table">
                    <thead>
                        <tr>
                            <th width="70">No.</th>
                            <th>Jenis Sampah</th>
                            <th class="text-right">Total Berat</th>
                            <th class="text-right">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekap['penimbangan']['rincian'] as $index => $item)
                            <tr>
                                <td><span class="rekap-row-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <div class="rekap-type-cell">
                                        <span class="rekap-type-dot weighing-dot"></span>
                                        <strong>{{ $item->nama }}</strong>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <strong class="rekap-table-value">
                                        {{ number_format((float) $item->total_berat, 2, ',', '.') }} kg
                                    </strong>
                                </td>
                                <td class="text-right">
                                    <strong class="rekap-table-value rekap-money">
                                        Rp {{ number_format((float) $item->total_nilai, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="rekap-empty">
                                        <span>⚖</span>
                                        <strong>Belum ada data penimbangan</strong>
                                        <p>Data penimbangan untuk periode {{ $periode }} belum tersedia.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        {{-- RINCIAN PENYALURAN --}}
        <article class="rekap-data-panel" data-rekap-reveal>
            <div class="rekap-panel-heading">
                <div class="rekap-panel-title">
                    <div class="rekap-panel-icon distribution-icon">♡</div>
                    <div>
                        <span class="rekap-panel-kicker">BAGIAN 03</span>
                        <h3>Rincian Penyaluran</h3>
                        <p>Rekap penyaluran dana berdasarkan kategori penerima.</p>
                    </div>
                </div>
                <div class="rekap-panel-total">
                    <strong>Rp {{ number_format($rekap['penyaluran']['total_dana'], 0, ',', '.') }}</strong>
                    <span>Total penyaluran</span>
                </div>
            </div>

            <div class="rekap-distribution-stats">
                <div>
                    <span class="rekap-mini-icon">♡</span>
                    <div>
                        <strong>{{ number_format($rekap['penyaluran']['jumlah_penerima']) }}</strong>
                        <small>Jumlah penerima</small>
                    </div>
                </div>
                <div>
                    <span class="rekap-mini-icon">▤</span>
                    <div>
                        <strong>{{ number_format($rekap['penyaluran']['jumlah_transaksi']) }}</strong>
                        <small>Jumlah transaksi</small>
                    </div>
                </div>
            </div>

            <div class="rekap-table-wrap">
                <table class="rekap-table">
                    <thead>
                        <tr>
                            <th width="70">No.</th>
                            <th>Kategori Penyaluran</th>
                            <th class="text-right">Jumlah Transaksi</th>
                            <th class="text-right">Total Dana</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekap['penyaluran']['rincian'] as $index => $item)
                            <tr>
                                <td><span class="rekap-row-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <div class="rekap-type-cell">
                                        <span class="rekap-type-dot distribution-dot"></span>
                                        <strong>{{ $item->kategori }}</strong>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <strong class="rekap-table-value">
                                        {{ number_format((int) $item->jumlah_transaksi) }} transaksi
                                    </strong>
                                </td>
                                <td class="text-right">
                                    <strong class="rekap-table-value rekap-money">
                                        Rp {{ number_format((float) $item->total_dana, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="rekap-empty">
                                        <span>♡</span>
                                        <strong>Belum ada data penyaluran</strong>
                                        <p>Data penyaluran untuk periode {{ $periode }} belum tersedia.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="rekap-note" data-rekap-reveal>
        <div class="rekap-note-icon">✳</div>
        <div>
            <strong>Rekap diperbarui secara otomatis</strong>
            <p>
                Ringkasan ini dihitung dari data pengumpulan, penimbangan,
                dan penyaluran yang tercatat pada sistem untuk periode {{ $periode }}.
                Perubahan transaksi akan tercermin saat halaman rekap dimuat kembali.
            </p>
        </div>
    </section>

    <footer class="rekap-footer">
        <span>© {{ date('Y') }} Bank Sampah RW 04</span>
        <span>Mengelola Sampah, Membangun Kepedulian</span>
    </footer>

</main>
</body>
</html>
