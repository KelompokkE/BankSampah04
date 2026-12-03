@extends('admin.laporan-kegiatan.layout')

@section('title', 'Laporan Kegiatan')

@section('content')
<header class="laporan-topbar">
    <div>
        <span class="laporan-breadcrumb">Dashboard / Aktivitas / Laporan Kegiatan</span>
        <h1>Laporan Kegiatan</h1>
        <p>Dokumentasikan dan pantau kegiatan Bank Sampah RW 04 secara berkala.</p>
    </div>
    <div class="laporan-admin">
        <div class="laporan-admin-icon">♙</div>
        <div><strong>Administrator</strong><span>Pengelola Bank Sampah</span></div>
    </div>
</header>

<section class="laporan-hero" data-laporan-reveal>
    <div class="laporan-hero-content">
        <span class="laporan-eyebrow">DOKUMENTASI KEGIATAN</span>
        <h2>Catat Kegiatan,<br>Bangun Lingkungan Lebih Baik</h2>
        <p>Simpan cerita, aktivitas, dan dokumentasi setiap kegiatan agar perkembangan Bank Sampah RW 04 tercatat dengan rapi.</p>
        <a href="{{ route('admin.laporan-kegiatan.create') }}" class="laporan-primary-btn">
            <span>＋</span> Tambah Laporan
        </a>
    </div>
    <div class="laporan-hero-art" aria-hidden="true">
        <div class="laporan-art-circle">▤</div>
        <span>ACTIVITY REPORT</span>
    </div>
</section>

@if(session('success'))
    <div class="laporan-alert success" data-laporan-reveal>✓ {{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="laporan-alert error" data-laporan-reveal>
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<section class="laporan-stats">
    <article class="laporan-stat" data-laporan-reveal>
        <div class="laporan-stat-icon green">▤</div>
        <div><span>Total Laporan</span><strong>{{ $laporans->total() }}</strong><small>Seluruh laporan tersimpan</small></div>
    </article>
    <article class="laporan-stat" data-laporan-reveal>
        <div class="laporan-stat-icon light">▣</div>
        <div><span>Ditampilkan</span><strong>{{ $laporans->count() }}</strong><small>Laporan pada halaman ini</small></div>
    </article>
    <article class="laporan-stat" data-laporan-reveal>
        <div class="laporan-stat-icon soft">◷</div>
        <div><span>Periode</span><strong>{{ request('bulan') ? \Carbon\Carbon::create()->month((int) request('bulan'))->translatedFormat('M') : 'Semua' }}</strong><small>{{ request('tahun') ?: 'Semua tahun' }}</small></div>
    </article>
</section>

<section class="laporan-panel" data-laporan-reveal>
    <div class="laporan-panel-heading">
        <div>
            <span class="laporan-section-label">ARSIP KEGIATAN</span>
            <h2>Daftar Laporan Mingguan</h2>
            <p>Gunakan filter untuk menemukan laporan berdasarkan periode.</p>
        </div>
        <a href="{{ route('admin.laporan-kegiatan.create') }}" class="laporan-primary-btn laporan-add-small">＋ Buat Laporan</a>
    </div>

    <form action="{{ route('admin.laporan-kegiatan.index') }}" method="GET" class="laporan-filter">
        <label class="laporan-field">
            <span>Bulan</span>
            <select name="bulan">
                <option value="">Semua Bulan</option>
                @foreach(range(1, 12) as $bulan)
                    <option value="{{ $bulan }}" @selected(request('bulan') == $bulan)>
                        {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
        </label>
        <label class="laporan-field">
            <span>Minggu</span>
            <select name="minggu">
                <option value="">Semua Minggu</option>
                @foreach(range(1, 5) as $minggu)
                    <option value="{{ $minggu }}" @selected(request('minggu') == $minggu)>Minggu ke-{{ $minggu }}</option>
                @endforeach
            </select>
        </label>
        <label class="laporan-field">
            <span>Tahun</span>
            <input type="number" name="tahun" min="2020" max="2100" placeholder="Contoh: 2026" value="{{ request('tahun') }}">
        </label>
        <label class="laporan-field laporan-search-field">
            <span>Cari deskripsi</span>
            <input type="search" name="cari" placeholder="Cari laporan kegiatan..." value="{{ request('cari') }}">
        </label>
        <div class="laporan-filter-actions">
            <button type="submit" class="laporan-primary-btn">⌕ Cari</button>
            <a href="{{ route('admin.laporan-kegiatan.index') }}" class="laporan-secondary-btn">Reset</a>
        </div>
    </form>

    <div class="laporan-result-line">
        <span>Menampilkan <strong>{{ $laporans->firstItem() ?? 0 }}–{{ $laporans->lastItem() ?? 0 }}</strong> dari <strong>{{ $laporans->total() }}</strong> laporan</span>
    </div>

    <div class="laporan-grid">
        @forelse($laporans as $laporan)
            <article class="laporan-card" data-laporan-reveal>
                <a class="laporan-card-image" href="{{ route('admin.laporan-kegiatan.show', $laporan->id) }}">
                    @if($laporan->foto)
                        <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Dokumentasi kegiatan" loading="lazy">
                    @else
                        <div class="laporan-no-image"><span>▧</span><small>Belum ada dokumentasi</small></div>
                    @endif
                    <span class="laporan-week-tag">Minggu {{ $laporan->minggu }}</span>
                </a>
                <div class="laporan-card-body">
                    <div class="laporan-card-meta">
                        <span>◷ {{ \Carbon\Carbon::create()->month($laporan->bulan)->translatedFormat('F') }} {{ $laporan->tahun }}</span>
                        <span>{{ $laporan->tanggal->format('d M Y') }}</span>
                    </div>
                    <h3>Laporan Minggu ke-{{ $laporan->minggu }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($laporan->deskripsi, 145) }}</p>
                    <div class="laporan-card-actions">
                        <a href="{{ route('admin.laporan-kegiatan.show', $laporan->id) }}" class="laporan-detail-link">Lihat Detail <span>→</span></a>
                        <a href="{{ route('admin.laporan-kegiatan.edit', $laporan->id) }}" class="laporan-edit-link">Edit</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="laporan-empty">
                <div>▤</div>
                <h3>Belum Ada Laporan Kegiatan</h3>
                <p>Belum ada laporan yang sesuai dengan pencarian atau filter ini.</p>
                <a href="{{ route('admin.laporan-kegiatan.create') }}" class="laporan-primary-btn">＋ Tambah Laporan</a>
            </div>
        @endforelse
    </div>

    @if($laporans->hasPages())
        <div class="laporan-pagination">{{ $laporans->links() }}</div>
    @endif
</section>

<section class="laporan-info" data-laporan-reveal>
    <div class="laporan-info-icon">ⓘ</div>
    <div><strong>Informasi pengelolaan laporan</strong>
        <p>Setiap laporan mencatat periode bulan, tahun, minggu, tanggal kegiatan, deskripsi, dan dokumentasi foto opsional. Satu laporan hanya dapat dibuat untuk setiap minggu dalam bulan dan tahun yang sama.</p>
    </div>
</section>
@endsection
