@extends('admin.laporan-kegiatan.layout')

@section('title', 'Edit Laporan')

@section('content')
<header class="laporan-topbar">
    <div>
        <span class="laporan-breadcrumb">Dashboard / Laporan Kegiatan / Edit</span>
        <h1>Edit Laporan</h1>
        <p>Perbarui informasi dan dokumentasi kegiatan yang sudah tersimpan.</p>
    </div>
    <div class="laporan-admin"><div class="laporan-admin-icon">♙</div><div><strong>Administrator</strong><span>Pengelola Bank Sampah</span></div></div>
</header>

<section class="laporan-form-hero" data-laporan-reveal>
    <div><span class="laporan-eyebrow">PEMBARUAN ARSIP</span><h2>Perbarui Informasi<br>Kegiatan</h2><p>Pastikan data laporan tetap lengkap dan sesuai dengan kegiatan yang telah dilaksanakan.</p></div>
    <div class="laporan-form-hero-icon">✎</div>
</section>

@if($errors->any())
    <div class="laporan-alert error"><strong>Data belum dapat diperbarui:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form action="{{ route('admin.laporan-kegiatan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data" class="laporan-form-panel" data-laporan-reveal>
    @csrf
    @method('PUT')

    <div class="laporan-panel-heading"><div><span class="laporan-section-label">INFORMASI UTAMA</span><h2>Detail Kegiatan</h2><p>Ubah data yang diperlukan, lalu simpan perubahan.</p></div></div>

    <div class="laporan-form-grid">
        <label class="laporan-field"><span>Bulan <b>*</b></span>
            <select name="bulan" required>
                @foreach(range(1, 12) as $bulan)
                    <option value="{{ $bulan }}" @selected(old('bulan', $laporan->bulan) == $bulan)>{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}</option>
                @endforeach
            </select>
            @error('bulan')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
        <label class="laporan-field"><span>Tahun <b>*</b></span>
            <input type="number" name="tahun" min="2020" max="2100" value="{{ old('tahun', $laporan->tahun) }}" required>
            @error('tahun')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
        <label class="laporan-field"><span>Minggu ke- <b>*</b></span>
            <select name="minggu" required>
                @foreach(range(1, 5) as $minggu)
                    <option value="{{ $minggu }}" @selected(old('minggu', $laporan->minggu) == $minggu)>Minggu ke-{{ $minggu }}</option>
                @endforeach
            </select>
            @error('minggu')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
        <label class="laporan-field"><span>Tanggal kegiatan <b>*</b></span>
            <input type="date" name="tanggal" value="{{ old('tanggal', $laporan->tanggal->format('Y-m-d')) }}" required>
            @error('tanggal')<small class="laporan-error">{{ $message }}</small>@enderror
        </label>
    </div>

    <div class="laporan-form-divider"></div>

    <label class="laporan-field"><span>Deskripsi kegiatan <b>*</b></span>
        <textarea name="deskripsi" id="laporanDeskripsi" maxlength="500" rows="6" required>{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
        <div class="laporan-char-count"><span id="laporanCharCount">0</span>/500 karakter</div>
        @error('deskripsi')<small class="laporan-error">{{ $message }}</small>@enderror
    </label>

    <div class="laporan-form-divider"></div>

    <div class="laporan-field">
        <span>Dokumentasi saat ini</span>
        @if($laporan->foto)
            <div class="laporan-current-photo"><img src="{{ asset('storage/' . $laporan->foto) }}" alt="Dokumentasi saat ini"></div>
        @else
            <div class="laporan-current-empty">▧ Belum ada dokumentasi pada laporan ini.</div>
        @endif
    </div>

    <div class="laporan-field laporan-upload-field">
        <span>Ganti foto dokumentasi <small>(Opsional)</small></span>
        <label class="laporan-upload" for="laporanFoto" id="laporanDropzone">
            <input type="file" name="foto" id="laporanFoto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
            <div class="laporan-upload-icon">⇧</div>
            <strong>Klik untuk memilih foto baru atau seret ke sini</strong>
            <small>Format JPG atau PNG, ukuran maksimal 5 MB. Kosongkan jika tidak ingin mengganti.</small>
        </label>
        <div class="laporan-preview-wrap" id="laporanPreviewWrap" hidden>
            <img id="laporanPreview" alt="Pratinjau foto baru">
            <div><strong id="laporanFileName"></strong><small id="laporanFileSize"></small></div>
            <button type="button" id="laporanRemovePhoto" class="laporan-remove-photo">Batalkan foto baru</button>
        </div>
        @error('foto')<small class="laporan-error">{{ $message }}</small>@enderror
    </div>

    <div class="laporan-form-actions">
        <a href="{{ route('admin.laporan-kegiatan.show', $laporan->id) }}" class="laporan-secondary-btn">← Kembali</a>
        <button type="submit" class="laporan-primary-btn">✓ Simpan Perubahan</button>
    </div>
</form>
@endsection
