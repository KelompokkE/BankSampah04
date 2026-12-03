<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Penyaluran Hasil - Bank Sampah RW 04</title>

    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/penyaluran.css',
        'resources/js/penyaluran.js'
    ])
</head>
<body class="penyaluran-page">

<div class="admin-layout">
    <div class="admin-scroll-progress" aria-hidden="true"></div>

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

        <a href="{{ route('admin.rekap-bulanan.index') }}" class="menu-item">
            <span>▣</span>Rekap
        </a>

        <a href="{{ route('admin.penyaluran.index') }}" class="menu-item active">
            <span>♡</span>Penyaluran
        </a>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-icon" title="Keluar">⇥</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        <header class="distribution-topbar">
            <div>
                <span class="eyebrow">KEPEDULIAN UNTUK SESAMA</span>
                <h1>Penyaluran Hasil</h1>
                <p>Dokumentasikan hasil pengelolaan sampah yang kembali memberi manfaat bagi masyarakat.</p>
            </div>
            <div class="admin-chip">
                <span class="admin-avatar">A</span>
                <span><strong>Administrator</strong><small>Pengelola Bank Sampah</small></span>
            </div>
        </header>

        @if(session('success'))
            <div class="notice notice-success">
                <span>✓</span>{{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="notice notice-error">
                <span>!</span>
                <div>
                    <strong>Data belum berhasil disimpan.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section class="distribution-hero" data-reveal-card>
            <div class="hero-decoration hero-decoration-one"></div>
            <div class="hero-decoration hero-decoration-two"></div>
            <div class="distribution-hero-copy">
                <span class="hero-kicker">DARI SAMPAH MENJADI MANFAAT</span>
                <h2>Langkah kecil yang<br><em>berarti bagi sesama.</em></h2>
                <p>Setiap sampah yang dikelola dengan baik dapat menjadi bagian dari bantuan dan kepedulian untuk warga yang membutuhkan.</p>
                <button type="button" class="distribution-primary-button" data-open-add>
                    <span>＋</span> Catat Penyaluran
                </button>
            </div>
            <div class="hero-illustration" aria-hidden="true">
                <div class="illustration-circle">
                    <span class="illustration-leaf">♧</span>
                    <span class="illustration-heart">♡</span>
                    <span class="illustration-spark spark-one">✦</span>
                    <span class="illustration-spark spark-two">✧</span>
                </div>
                <div class="illustration-caption">Peduli · Berbagi · Berkelanjutan</div>
            </div>
        </section>

        <section class="distribution-stats">
            <article class="distribution-stat" data-reveal-card>
                <div class="stat-icon stat-icon-green">↗</div>
                <div class="stat-copy">
                    <span>Total Dana Disalurkan</span>
                    <strong>Rp {{ number_format((float) $totalDana, 0, ',', '.') }}</strong>
                    <small>Akumulasi seluruh penyaluran</small>
                </div>
            </article>
            <article class="distribution-stat" data-reveal-card>
                <div class="stat-icon stat-icon-sage">♡</div>
                <div class="stat-copy">
                    <span>Total Penerima</span>
                    <strong>{{ number_format($totalPenerima, 0, ',', '.') }}</strong>
                    <small>Nama penerima yang tercatat</small>
                </div>
            </article>
            <article class="distribution-stat" data-reveal-card>
                <div class="stat-icon stat-icon-gold">✿</div>
                <div class="stat-copy">
                    <span>Penyaluran Janda</span>
                    <strong>Rp {{ number_format((float) $totalJanda, 0, ',', '.') }}</strong>
                    <small>Total berdasarkan kategori</small>
                </div>
            </article>
            <article class="distribution-stat" data-reveal-card>
                <div class="stat-icon stat-icon-peach">☼</div>
                <div class="stat-copy">
                    <span>Yatim Piatu & Dhuafa</span>
                    <strong>Rp {{ number_format((float) ($totalYatim + $totalDhuafa), 0, ',', '.') }}</strong>
                    <small>Gabungan dua kategori</small>
                </div>
            </article>
        </section>

        <section class="distribution-section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">CERITA KEBAIKAN</span>
                    <h2>Dokumentasi <em>penyaluran.</em></h2>
                    <p>Foto dan catatan kegiatan penyaluran hasil Bank Sampah RW 04.</p>
                </div>
                <span class="record-count">{{ $penyalurans->count() }} catatan</span>
            </div>

            <div class="distribution-toolbar">
                <div class="distribution-search">
                    <span>⌕</span>
                    <input type="search" id="distributionSearch" placeholder="Cari nama, kategori, atau keterangan...">
                </div>
                <select id="categoryFilter" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    <option value="Janda">Janda</option>
                    <option value="Anak Yatim Piatu">Anak Yatim Piatu</option>
                    <option value="Dhuafa">Dhuafa</option>
                </select>
            </div>

            @if($penyalurans->isNotEmpty())
                <div class="distribution-gallery" id="distributionGallery">
                    @foreach($penyalurans as $item)
                        <article class="distribution-card"
                            data-distribution-card
                            data-category="{{ $item->kategori }}"
                            data-search="{{ strtolower($item->nama_penerima . ' ' . $item->kategori . ' ' . ($item->keterangan ?? '')) }}"
                            data-reveal-card>
                            <div class="distribution-photo">
                                @if($item->foto_path)
                                    <img src="{{ asset('storage/' . $item->foto_path) }}"
                                         alt="Dokumentasi penyaluran {{ $item->kategori }}"
                                         loading="lazy">
                                @else
                                    <div class="photo-placeholder">
                                        <span>♡</span>
                                        <small>Dokumentasi belum tersedia</small>
                                    </div>
                                @endif
                                <span class="photo-category">{{ $item->kategori }}</span>
                            </div>

                            <div class="distribution-card-body">
                                <div class="distribution-card-date">
                                    <span>▦</span>
                                    {{ $item->tanggal_penyaluran->translatedFormat('d F Y') }}
                                </div>
                                <h3>{{ $item->nama_penerima }}</h3>
                                <div class="distribution-card-amount">
                                    <small>Jumlah bantuan</small>
                                    <strong>Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}</strong>
                                </div>
                                @if($item->keterangan)
                                    <p class="distribution-description">{{ $item->keterangan }}</p>
                                @else
                                    <p class="distribution-description muted-description">Tidak ada keterangan tambahan.</p>
                                @endif
                                <div class="distribution-card-actions">
                                    <button type="button" class="card-action edit-action"
                                        data-edit-distribution
                                        data-id="{{ $item->id }}"
                                        data-date="{{ $item->tanggal_penyaluran->format('Y-m-d') }}"
                                        data-name="{{ $item->nama_penerima }}"
                                        data-category="{{ $item->kategori }}"
                                        data-amount="{{ $item->jumlah }}"
                                        data-note="{{ $item->keterangan }}"
                                        data-photo="{{ $item->foto_path ? asset('storage/' . $item->foto_path) : '' }}">
                                        ✎ Edit
                                    </button>
                                    <form action="{{ route('admin.penyaluran.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus catatan penyaluran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="card-action delete-action">⌫ Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="distribution-no-results" id="distributionNoResults" hidden>
                    <span>⌕</span>
                    <strong>Data tidak ditemukan</strong>
                    <p>Coba gunakan kata kunci atau kategori yang berbeda.</p>
                </div>
            @else
                <div class="distribution-empty">
                    <span>♡</span>
                    <h3>Belum ada dokumentasi penyaluran</h3>
                    <p>Catat penyaluran pertama untuk mulai membangun dokumentasi kegiatan berbagi.</p>
                    <button type="button" class="distribution-primary-button" data-open-add>＋ Tambah Penyaluran</button>
                </div>
            @endif
        </section>

        <footer class="distribution-footer">
            <span>♡</span>
            <p>Setiap kontribusi memiliki arti. Terima kasih telah menjadi bagian dari perubahan.</p>
        </footer>
    </main>
</div>

<div class="distribution-modal" id="distributionModal" aria-hidden="true">
    <div class="distribution-modal-panel" role="dialog" aria-modal="true" aria-labelledby="distributionModalTitle">
        <div class="modal-heading">
            <div>
                <span class="eyebrow">DOKUMENTASI KEGIATAN</span>
                <h2 id="distributionModalTitle">Tambah Penyaluran</h2>
                <p>Lengkapi informasi bantuan dan dokumentasi foto.</p>
            </div>
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup">×</button>
        </div>

        <form id="distributionForm" method="POST" action="{{ route('admin.penyaluran.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="distributionMethod" value="POST">

            <div class="form-grid">
                <div class="distribution-form-group">
                    <label for="distributionDate">Tanggal Penyaluran <span>*</span></label>
                    <input type="date" id="distributionDate" name="tanggal_penyaluran" value="{{ old('tanggal_penyaluran') }}" required>
                </div>

                <div class="distribution-form-group">
                    <label for="distributionCategory">Kategori Penerima <span>*</span></label>
                    <select id="distributionCategory" name="kategori" required>
                        <option value="">Pilih kategori</option>
                        <option value="Janda" @selected(old('kategori') === 'Janda')>Janda</option>
                        <option value="Anak Yatim Piatu" @selected(old('kategori') === 'Anak Yatim Piatu')>Anak Yatim Piatu</option>
                        <option value="Dhuafa" @selected(old('kategori') === 'Dhuafa')>Dhuafa</option>
                    </select>
                </div>

                <div class="distribution-form-group form-full">
                    <label for="distributionName">Nama Penerima <span>*</span></label>
                    <input type="text" id="distributionName" name="nama_penerima" value="{{ old('nama_penerima') }}" placeholder="Masukkan nama penerima" maxlength="255" required>
                </div>

                <div class="distribution-form-group form-full">
                    <label for="distributionAmount">Jumlah Penyaluran (Rp) <span>*</span></label>
                    <div class="amount-input-wrap">
                        <span>Rp</span>
                        <input type="number" id="distributionAmount" name="jumlah" value="{{ old('jumlah') }}" min="1" step="1" placeholder="Contoh: 100000" required>
                    </div>
                </div>

                <div class="distribution-form-group form-full">
                    <label for="distributionNote">Keterangan</label>
                    <textarea id="distributionNote" name="keterangan" rows="3" placeholder="Tuliskan catatan singkat kegiatan (opsional)">{{ old('keterangan') }}</textarea>
                </div>

                <div class="distribution-form-group form-full">
                    <label for="distributionPhoto">Foto Dokumentasi</label>
                    <div class="photo-upload-area">
                        <input type="file" id="distributionPhoto" name="foto" accept="image/jpeg,image/png,image/webp">
                        <div class="upload-placeholder" id="uploadPlaceholder">
                            <span>↑</span>
                            <strong>Pilih foto dokumentasi</strong>
                            <small>JPG, PNG, atau WEBP · Maksimal 5 MB</small>
                        </div>
                        <img src="" alt="Pratinjau foto dokumentasi" id="photoPreview" hidden>
                    </div>
                    <p class="existing-photo-note" id="existingPhotoNote" hidden>Foto lama akan diganti setelah data disimpan.</p>
                </div>
            </div>

            <div class="modal-form-actions">
                <button type="button" class="modal-cancel" data-close-modal>Batal</button>
                <button type="submit" class="distribution-primary-button" id="distributionSubmit">Simpan Penyaluran</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
