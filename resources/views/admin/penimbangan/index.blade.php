<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Penimbangan - Bank Sampah RW 04</title>

    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/penimbangan.css',
        'resources/js/penimbangan.js'
    ])
</head>
<body class="timbang-page">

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

        <a href="{{ route('admin.penimbangan.index') }}" class="menu-item active">
            <span>⚖</span>Timbang
        </a>

        <a href="{{ route('admin.rekap-bulanan.index') }}" class="menu-item">
            <span>▣</span>Rekap
        </a>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-icon" title="Keluar">⇥</button>
            </form>
        </div>
    </aside>

    <main class="timbang-main">

        <header class="timbang-topbar">
            <div>
                <span class="timbang-breadcrumb">Dashboard / Pengelolaan / Penimbangan</span>
                <h1>Penimbangan</h1>
                <p>Catat hasil penimbangan sampah dan hitung nilai berdasarkan harga jenis sampah.</p>
            </div>

            <div class="timbang-admin">
                <div class="timbang-admin-icon">♙</div>
                <div>
                    <strong>Administrator</strong>
                    <span>Pengelola Bank Sampah</span>
                </div>
            </div>
        </header>

        <section class="timbang-hero">
            <div class="timbang-hero-content">
                <span class="timbang-eyebrow">PENGELOLAAN HASIL PENIMBANGAN</span>
                <h2>Catat Berat,<br>Hitung Nilainya</h2>
                <p>
                    Masukkan tanggal, jenis sampah, dan berat hasil penimbangan.
                    Sistem akan menghitung nilai secara otomatis berdasarkan
                    harga per kilogram yang tersimpan pada data jenis sampah.
                </p>
                <button type="button" class="timbang-primary-btn" id="addTimbangBtn">
                    <span>＋</span> Tambah Penimbangan
                </button>
            </div>

            <div class="timbang-hero-art" aria-hidden="true">
                <div class="timbang-art-circle">
                    <span>⚖</span>
                </div>
                <div class="timbang-art-label">WEIGHING DATA</div>
                <div class="timbang-art-small">RW 04</div>
            </div>
        </section>

        @if(session('success'))
            <div class="timbang-alert success" role="status">
                <span>✓</span>
                <div>{{ session('success') }}</div>
                <button type="button" data-dismiss-alert aria-label="Tutup">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="timbang-alert error" role="alert">
                <span>!</span>
                <div>
                    <strong>Data belum berhasil diproses.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" data-dismiss-alert aria-label="Tutup">&times;</button>
            </div>
        @endif

        <section class="timbang-summary">
            <article class="timbang-summary-card" data-timbang-reveal>
                <div class="timbang-summary-icon green">▤</div>
                <div class="timbang-summary-info">
                    <span>Total Transaksi</span>
                    <strong data-count="{{ $totalTransaksi }}">{{ number_format($totalTransaksi, 0, ',', '.') }}</strong>
                    <small>Seluruh catatan penimbangan</small>
                </div>
            </article>

            <article class="timbang-summary-card" data-timbang-reveal>
                <div class="timbang-summary-icon light">⚖</div>
                <div class="timbang-summary-info">
                    <span>Total Berat Sampah</span>
                    <strong>{{ number_format($totalBerat, 2, ',', '.') }} <small class="unit">kg</small></strong>
                    <small>Akumulasi berat tercatat</small>
                </div>
            </article>

            <article class="timbang-summary-card" data-timbang-reveal>
                <div class="timbang-summary-icon soft">Rp</div>
                <div class="timbang-summary-info">
                    <span>Total Nilai Penimbangan</span>
                    <strong class="summary-money">Rp {{ number_format($totalNilai, 0, ',', '.') }}</strong>
                    <small>Akumulasi nilai seluruh transaksi</small>
                </div>
            </article>
        </section>

        <section class="timbang-table-section" data-timbang-reveal>
            <div class="timbang-table-heading">
                <div>
                    <span class="timbang-section-label">RIWAYAT TRANSAKSI</span>
                    <h2>Daftar Penimbangan</h2>
                    <p>Riwayat berat, harga per kilogram, dan nilai setiap penimbangan.</p>
                </div>

                <button type="button" class="timbang-primary-btn" id="addTimbangBtnTop">
                    <span>＋</span> Tambah Data
                </button>
            </div>

            <div class="timbang-toolbar">
                <div class="timbang-search">
                    <span>⌕</span>
                    <input
                        type="search"
                        id="searchTimbang"
                        placeholder="Cari jenis sampah atau tanggal..."
                        autocomplete="off"
                    >
                </div>

                <div class="timbang-result-count">
                    Menampilkan <strong id="visibleTimbang">{{ $penimbangan->count() }}</strong>
                    dari {{ $penimbangan->count() }} transaksi
                </div>
            </div>

            <div class="timbang-table-wrap">
                <table class="timbang-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Jenis Sampah</th>
                            <th>Berat</th>
                            <th>Harga / Kg</th>
                            <th>Total Nilai</th>
                            <th class="action-heading">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="timbangTableBody">
                        @forelse($penimbangan as $item)
                            <tr class="timbang-data-row">
                                <td class="timbang-number">{{ $loop->iteration }}</td>

                                <td class="timbang-date"
                                    data-search-date="{{ $item->tanggal->format('d/m/Y') }}">
                                    <span class="date-icon">▦</span>
                                    {{ $item->tanggal->format('d/m/Y') }}
                                </td>

                                <td>
                                    <div class="timbang-type-cell">
                                        <span class="timbang-type-icon">♻</span>
                                        <div>
                                            <strong>{{ $item->jenisSampah->nama ?? 'Jenis tidak tersedia' }}</strong>
                                            @if($item->jenisSampah && !$item->jenisSampah->aktif)
                                                <small class="timbang-old-type">Jenis saat ini nonaktif</small>
                                            @else
                                                <small>Hasil penimbangan</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="timbang-weight">
                                    {{ number_format($item->berat, 2, ',', '.') }} <span>kg</span>
                                </td>

                                <td class="timbang-price">
                                    Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                                </td>

                                <td class="timbang-total">
                                    Rp {{ number_format($item->total, 0, ',', '.') }}
                                </td>

                                <td>
                                    <div class="timbang-actions">
                                        <button
                                            type="button"
                                            class="timbang-action-btn edit"
                                            data-edit-timbang
                                            data-id="{{ $item->id }}"
                                            data-date="{{ $item->tanggal->format('Y-m-d') }}"
                                            data-type="{{ $item->jenis_sampah_id }}"
                                            data-weight="{{ $item->berat }}"
                                            data-price="{{ $item->harga_per_kg }}"
                                            title="Edit penimbangan"
                                        >✎</button>

                                        <form
                                            action="{{ route('admin.penimbangan.destroy', $item->id) }}"
                                            method="POST"
                                            class="timbang-delete-form"
                                            data-delete-form
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="timbang-action-btn delete"
                                                title="Hapus penimbangan"
                                            >⌫</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="timbang-empty-row">
                                <td colspan="7">
                                    <div class="timbang-empty">
                                        <div>⚖</div>
                                        <strong>Belum ada data penimbangan</strong>
                                        <p>Catatan penimbangan yang ditambahkan akan muncul di sini.</p>
                                        <button type="button" class="timbang-empty-btn" id="addTimbangEmptyBtn">
                                            Tambah Penimbangan Pertama
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="timbang-table-footer">
                <span>Bank Sampah RW 04</span>
                <span>{{ $penimbangan->count() }} transaksi tersimpan</span>
            </div>
        </section>

        <section class="timbang-info" data-timbang-reveal>
            <div class="timbang-info-icon">ⓘ</div>
            <div>
                <strong>Informasi perhitungan penimbangan</strong>
                <p>
                    Total nilai dihitung dari berat sampah dikalikan harga per kilogram.
                    Harga transaksi yang sudah tersimpan tetap menjadi acuan riwayat,
                    meskipun harga pada data jenis sampah diperbarui.
                </p>
            </div>
        </section>

        <footer class="timbang-footer">
            Bank Sampah RW 04 · Sistem Informasi Pengelolaan Sampah
        </footer>
    </main>

    <!-- MODAL TAMBAH / EDIT -->
    <div
        class="timbang-modal"
        id="timbangModal"
        aria-hidden="true"
        data-auto-open="{{ $errors->any() ? 'true' : 'false' }}"
    >
        <div class="timbang-modal-backdrop" data-close-timbang></div>

        <section class="timbang-modal-panel" role="dialog" aria-modal="true" aria-labelledby="timbangModalTitle">
            <div class="timbang-modal-header">
                <div>
                    <span class="timbang-modal-eyebrow">FORM TRANSAKSI</span>
                    <h2 id="timbangModalTitle">Tambah Penimbangan</h2>
                    <p id="timbangModalDescription">Lengkapi informasi hasil penimbangan sampah.</p>
                </div>
                <button type="button" class="timbang-modal-close" data-close-timbang aria-label="Tutup">&times;</button>
            </div>

            <form
                id="timbangForm"
                action="{{ route('admin.penimbangan.store') }}"
                method="POST"
                class="timbang-form"
            >
                @csrf
                <input type="hidden" name="_method" id="timbangMethod" value="POST">

                <div class="timbang-form-field">
                    <label for="timbangTanggal">Tanggal Penimbangan</label>
                    <input
                        type="date"
                        id="timbangTanggal"
                        name="tanggal"
                        value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="timbang-form-field">
                    <label for="timbangJenis">Jenis Sampah</label>
                    <select id="timbangJenis" name="jenis_sampah_id" required>
                        <option value="">Pilih jenis sampah</option>
                        @foreach($jenisSampah as $jenis)
                            <option
                                value="{{ $jenis->id }}"
                                data-price="{{ $jenis->harga_per_kg }}"
                                data-active="{{ $jenis->aktif ? '1' : '0' }}"
                                @disabled(!$jenis->aktif)
                                @selected((string) old('jenis_sampah_id') === (string) $jenis->id)
                            >
                                {{ $jenis->nama }}
                                — Rp {{ number_format($jenis->harga_per_kg, 0, ',', '.') }}/kg
                                {{ !$jenis->aktif ? '(Nonaktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="timbang-field-hint">Hanya jenis sampah aktif yang dapat digunakan untuk penimbangan baru.</small>
                </div>

                <div class="timbang-form-field">
                    <label for="timbangBerat">Berat Sampah</label>
                    <div class="timbang-weight-input">
                        <input
                            type="number"
                            id="timbangBerat"
                            name="berat"
                            min="0.01"
                            step="0.01"
                            placeholder="Contoh: 5.50"
                            value="{{ old('berat') }}"
                            required
                        >
                        <span>KG</span>
                    </div>
                </div>

                <div class="timbang-calculation">
                    <div class="timbang-calc-item">
                        <span>Harga per Kilogram</span>
                        <strong id="timbangPricePreview">Rp 0</strong>
                    </div>
                    <div class="timbang-calc-divider"></div>
                    <div class="timbang-calc-item result">
                        <span>Perkiraan Total Nilai</span>
                        <strong id="timbangTotalPreview">Rp 0</strong>
                    </div>
                    <p class="timbang-calc-note">Berat × Harga per kilogram</p>
                </div>

                <div class="timbang-form-error" id="timbangFormError" aria-live="polite"></div>

                <div class="timbang-form-actions">
                    <button type="button" class="timbang-cancel-btn" data-close-timbang>Batal</button>
                    <button type="submit" class="timbang-save-btn" id="timbangSaveBtn">
                        Simpan Penimbangan
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        window.penimbanganConfig = {
            storeUrl: @json(route('admin.penimbangan.store')),
            updateUrlTemplate: @json(url('/admin/penimbangan/__ID__')),
            oldInput: {
                tanggal: @json(old('tanggal')),
                jenis: @json(old('jenis_sampah_id')),
                berat: @json(old('berat'))
            }
        };
    </script>

</body>
</html>
