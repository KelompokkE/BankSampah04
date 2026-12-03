@extends('admin.laporan-kegiatan.layout')

@section('title', 'Tambah Laporan')

@section('content')
<header class="laporan-topbar">
    <div>
        <span class="laporan-breadcrumb">Dashboard / Laporan Kegiatan / Tambah</span>
        <h1>Tambah Laporan</h1>
        <p>Catat kegiatan mingguan dan unggah dokumentasi jika tersedia.</p>
    </div>
    <div class="laporan-admin"><div class="laporan-admin-icon">♙</div><div><strong>Administrator</strong><span>Pengelola Bank Sampah</span></div></div>
</header>

<section class="laporan-form-hero" data-laporan-reveal>
    <div><span class="laporan-eyebrow">FORMULIR KEGIATAN</span><h2>Bagikan Cerita<br>Kegiatan Bank Sampah</h2><p>Lengkapi informasi kegiatan agar dapat menjadi arsip dan dokumentasi bersama.</p></div>
    <div class="laporan-form-hero-icon">▤</div>
</section>

@if($errors->any())
    <div class="laporan-alert error"><strong>Data belum dapat disimpan:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form action="{{ route('admin.laporan-kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="laporan-form-panel" data-laporan-reveal>
    @csrf
    <div class="laporan-panel-heading">
        <div><span class="laporan-section-label">INFORMASI UTAMA</span><h2>Detail Kegiatan</h2><p>Kolom bertanda * wajib diisi.</p></div>
    </div>

    <div class="laporan-form-grid">
        <label class="laporan-field"><span>Bulan <b>*</b></span>
            <select name="bulan" required>
                @foreach(range(1, 12) as $bulan)
                    <option value="{{ $bulan }}" @selected(old('bulan', now()->month) == $bulan)>{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}</option>
                @endforeach
            </select>
            @error('bulan')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
        <label class="laporan-field"><span>Tahun <b>*</b></span>
            <input type="number" name="tahun" min="2020" max="2100" value="{{ old('tahun', now()->year) }}" required>
            @error('tahun')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
        <label class="laporan-field"><span>Minggu ke- <b>*</b></span>
            <select name="minggu" required>
                <option value="">Pilih minggu</option>
                @foreach(range(1, 5) as $minggu)
                    <option value="{{ $minggu }}" @selected(old('minggu') == $minggu)>Minggu ke-{{ $minggu }}</option>
                @endforeach
            </select>
            @error('minggu')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
        <label class="laporan-field"><span>Tanggal kegiatan <b>*</b></span>
            <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required>
            @error('tanggal')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
    </div>

    <div class="laporan-form-divider"></div>

    <label class="laporan-field"><span>Deskripsi kegiatan <b>*</b></span>
        <textarea name="deskripsi" id="laporanDeskripsi" maxlength="500" rows="6" placeholder="Ceritakan kegiatan yang dilakukan, prosesnya, dan hasil yang diperoleh..." required>{{ old('deskripsi') }}</textarea>
        <div class="laporan-char-count"><span id="laporanCharCount">0</span>/500 karakter</div>
        @error('deskripsi')<small class="laporan-error">{{ $message }}</small>@enderror
    </label>

    <div class="laporan-form-divider"></div>

    <div class="laporan-field">
        <span>Dokumentasi kegiatan <small>(Opsional)</small></span>
        <label class="laporan-upload" for="laporanFoto" id="laporanDropzone">
            <input type="file" name="foto" id="laporanFoto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
            <div class="laporan-upload-icon">⇧</div>
            <strong>Klik untuk memilih foto atau seret ke sini</strong>
            <small>Format JPG atau PNG, ukuran maksimal 5 MB</small>
        </label>
        <div class="laporan-preview-wrap" id="laporanPreviewWrap" hidden>
            <img id="laporanPreview" alt="Pratinjau dokumentasi">
            <div><strong id="laporanFileName"></strong><small id="laporanFileSize"></small></div>
            <button type="button" id="laporanRemovePhoto" class="laporan-remove-photo">Hapus foto</button>
        </div>
        @error('foto')<small class="laporan-error">{{ $message }}</small>@enderror
    </div>

    <div class="laporan-form-actions">
        <a href="{{ route('admin.laporan-kegiatan.index') }}" class="laporan-secondary-btn">← Kembali</a>
        <button type="submit" class="laporan-primary-btn">✓ Simpan Laporan</button>
    </div>
</form>
@endsection
