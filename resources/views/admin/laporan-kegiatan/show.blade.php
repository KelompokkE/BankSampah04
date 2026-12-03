@extends('admin.laporan-kegiatan.layout')

@section('title', 'Detail Laporan')

@section('content')
<header class="laporan-topbar">
    <div>
        <span class="laporan-breadcrumb">Dashboard / Laporan Kegiatan / Detail</span>
        <h1>Detail Laporan</h1>
        <p>Lihat informasi lengkap dan dokumentasi kegiatan Bank Sampah RW 04.</p>
    </div>
    <div class="laporan-admin"><div class="laporan-admin-icon">♙</div><div><strong>Administrator</strong><span>Pengelola Bank Sampah</span></div></div>
</header>

<section class="laporan-detail-hero" data-laporan-reveal>
    <div>
        <span class="laporan-eyebrow">ARSIP KEGIATAN</span>
        <h2>Laporan Minggu ke-{{ $laporan->minggu }}</h2>
        <p>{{ \Carbon\Carbon::create()->month($laporan->bulan)->translatedFormat('F') }} {{ $laporan->tahun }} · {{ $laporan->tanggal->translatedFormat('d F Y') }}</p>
    </div>
    <div class="laporan-detail-hero-icon">▤</div>
</section>

<section class="laporan-detail-panel" data-laporan-reveal>
    <div class="laporan-panel-heading">
        <div><span class="laporan-section-label">INFORMASI LAPORAN</span><h2>Ringkasan Kegiatan</h2></div>
        <span class="laporan-week-pill">Minggu ke-{{ $laporan->minggu }}</span>
    </div>
    <div class="laporan-detail-meta">
        <div><span>Periode</span><strong>{{ \Carbon\Carbon::create()->month($laporan->bulan)->translatedFormat('F') }} {{ $laporan->tahun }}</strong></div>
        <div><span>Minggu</span><strong>Minggu ke-{{ $laporan->minggu }}</strong></div>
        <div><span>Tanggal Kegiatan</span><strong>{{ $laporan->tanggal->translatedFormat('d F Y') }}</strong></div>
    </div>
    <div class="laporan-detail-description">
        <span class="laporan-section-label">DESKRIPSI KEGIATAN</span>
        <p>{{ $laporan->deskripsi }}</p>
    </div>
    <div class="laporan-detail-documentation">
        <span class="laporan-section-label">DOKUMENTASI KEGIATAN</span>
        @if($laporan->foto)
            <a href="{{ asset('storage/' . $laporan->foto) }}" target="_blank" rel="noopener" class="laporan-detail-photo-link">
                <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Dokumentasi kegiatan">
                <span>Klik foto untuk melihat ukuran penuh ↗</span>
            </a>
        @else
            <div class="laporan-current-empty">▧ Belum ada foto dokumentasi untuk laporan ini.</div>
        @endif
    </div>
    <div class="laporan-form-actions">
        <a href="{{ route('admin.laporan-kegiatan.index') }}" class="laporan-secondary-btn">← Kembali ke Daftar</a>
        <a href="{{ route('admin.laporan-kegiatan.edit', $laporan->id) }}" class="laporan-primary-btn">✎ Edit Laporan</a>
        <form action="{{ route('admin.laporan-kegiatan.destroy', $laporan->id) }}" method="POST" data-laporan-delete>
            @csrf
            @method('DELETE')
            <button type="submit" class="laporan-danger-btn">Hapus Laporan</button>
        </form>
    </div>
</section>
@endsection
