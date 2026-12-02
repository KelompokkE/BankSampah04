<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penyaluran Hasil - Bank Sampah RW 04</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f7f3;
            color: #243b2d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #103c2b;
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin: 5px 10px 35px;
            line-height: 1.5;
        }

        .brand small {
            display: block;
            font-size: 12px;
            color: #b8d6c2;
            font-weight: normal;
        }

        .menu-title {
            color: #a9c7b2;
            font-size: 11px;
            margin: 20px 10px 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: #e0eee4;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #28734e;
            color: white;
        }

        .main {
            flex: 1;
            padding: 32px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #7b8c80;
            font-size: 14px;
        }

        .admin-label {
            background: white;
            padding: 11px 16px;
            border-radius: 10px;
            font-size: 13px;
            box-shadow: 0 2px 8px #00000008;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            border-radius: 13px;
            padding: 21px;
            box-shadow: 0 3px 12px #00000008;
            border: 1px solid #e8eee9;
        }

        .summary-card p {
            color: #78887c;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .summary-card h2 {
            font-size: 23px;
            color: #174b32;
        }

        .summary-card small {
            display: block;
            color: #8a9a8e;
            margin-top: 8px;
            font-size: 12px;
        }

        .content-card {
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 12px #00000008;
            border: 1px solid #e8eee9;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .content-header h2 {
            font-size: 18px;
        }

        .btn {
            border: none;
            padding: 11px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #23764b;
            color: white;
        }

        .btn-primary:hover {
            background: #185c38;
        }

        .btn-edit {
            background: #fff4d8;
            color: #9b6b00;
            padding: 8px 11px;
        }

        .btn-delete {
            background: #ffe5e5;
            color: #c43c3c;
            padding: 8px 11px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #f2f7f3;
            color: #52675a;
            font-size: 12px;
            text-align: left;
            padding: 15px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf1ed;
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #e8f5ec;
            color: #28734e;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #8b9a8e;
        }

        .message {
            background: #e5f5e9;
            color: #21643c;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            color: #c0392b;
            font-size: 12px;
            margin-top: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: #00000070;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 10;
        }

        .modal.show {
            display: flex;
        }

        .modal-box {
            background: white;
            width: 100%;
            max-width: 520px;
            padding: 25px;
            border-radius: 14px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .close {
            border: none;
            background: none;
            font-size: 25px;
            cursor: pointer;
            color: #777;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #dce5dd;
            border-radius: 8px;
            padding: 12px;
            font-size: 13px;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #39875b;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancel {
            background: #edf1ed;
            color: #52675a;
        }

        .action-group {
            display: flex;
            gap: 6px;
        }

        @media (max-width: 1000px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 18px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .content-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            🌿 BANK SAMPAH
            <small>RW 04 Cikokol</small>
        </div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}">⌂ Dashboard</a>
            <a href="{{ route('admin.nasabah.index') }}">♙ Data Nasabah</a>
            <a href="{{ route('admin.pengumpulan.index') }}">♻ Pengumpulan</a>
            <a href="{{ route('admin.jenis-sampah.index') }}">▤ Jenis Sampah</a>
            <a href="{{ route('admin.penimbangan.index') }}">⚖ Penimbangan</a>
            <a href="{{ route('admin.penyaluran.index') }}" class="active">♡ Penyaluran Hasil</a>
        </nav>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Penyaluran Hasil</h1>
                <p class="subtitle">Kelola dan pantau penyaluran hasil Bank Sampah RW 04 Cikokol.</p>
            </div>

            <div class="admin-label">Administrator</div>
        </div>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="message" style="background:#fff0f0;color:#a83232;">
                Ada data yang belum sesuai. Silakan periksa kembali formulir.
            </div>
        @endif

        <section class="summary">
            <div class="summary-card">
                <p>Total Dana Disalurkan</p>
                <h2>Rp {{ number_format($totalDana, 0, ',', '.') }}</h2>
                <small>Akumulasi seluruh penyaluran</small>
            </div>

            <div class="summary-card">
                <p>Total Penerima</p>
                <h2>{{ $totalPenerima }}</h2>
                <small>Nama penerima yang tercatat</small>
            </div>

            <div class="summary-card">
                <p>Penyaluran Janda</p>
                <h2>Rp {{ number_format($totalJanda, 0, ',', '.') }}</h2>
                <small>Total berdasarkan kategori</small>
            </div>

            <div class="summary-card">
                <p>Penyaluran Yatim Piatu & Dhuafa</p>
                <h2>Rp {{ number_format($totalYatim + $totalDhuafa, 0, ',', '.') }}</h2>
                <small>Gabungan dua kategori</small>
            </div>
        </section>

        <section class="content-card">
            <div class="content-header">
                <div>
                    <h2>Riwayat Penyaluran</h2>
                    <p class="subtitle" style="margin-top:7px;">
                        Daftar penyaluran hasil kepada penerima manfaat.
                    </p>
                </div>

                <button class="btn btn-primary" onclick="openAddModal()">
                    + Tambah Penyaluran
                </button>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Penerima</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($penyalurans as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->tanggal_penyaluran->format('d/m/Y') }}</td>
                                <td>{{ $item->nama_penerima }}</td>
                                <td><span class="badge">{{ $item->kategori }}</span></td>
                                <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $item->keterangan ?: '-' }}</td>
                                <td>
                                    <div class="action-group">
                                        <button
                                            class="btn btn-edit"
                                            onclick="openEditModal(
                                                {{ $item->id }},
                                                @js($item->tanggal_penyaluran->format('Y-m-d')),
                                                @js($item->nama_penerima),
                                                @js($item->kategori),
                                                @js($item->jumlah),
                                                @js($item->keterangan)
                                            )">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.penyaluran.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    <div style="font-size:30px;margin-bottom:10px;">🌱</div>
                                    Belum ada data penyaluran.
                                    <br>
                                    Silakan klik tombol Tambah Penyaluran untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<!-- Modal Tambah dan Edit -->
<div class="modal" id="formModal">
    <div class="modal-box">
        <div class="modal-header">
            <h2 id="modalTitle">Tambah Penyaluran</h2>
            <button class="close" onclick="closeModal()">&times;</button>
        </div>

        <form id="penyaluranForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-group">
                <label>Tanggal Penyaluran</label>
                <input type="date" name="tanggal_penyaluran" id="tanggal" required>
                @error('tanggal_penyaluran') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nama Penerima</label>
                <input type="text" name="nama_penerima" id="nama" placeholder="Masukkan nama penerima" required>
                @error('nama_penerima') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Kategori Penerima</label>
                <select name="kategori" id="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Janda">Janda</option>
                    <option value="Anak Yatim Piatu">Anak Yatim Piatu</option>
                    <option value="Dhuafa">Dhuafa</option>
                </select>
                @error('kategori') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Penyaluran (Rp)</label>
                <input type="number" name="jumlah" id="jumlah" min="1" step="1" placeholder="Contoh: 100000" required>
                @error('jumlah') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                @error('keterangan') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('formModal');
    const form = document.getElementById('penyaluranForm');

    function openAddModal() {
        form.action = "{{ route('admin.penyaluran.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('modalTitle').textContent = 'Tambah Penyaluran';
        form.reset();
        modal.classList.add('show');
    }

    function openEditModal(id, tanggal, nama, kategori, jumlah, keterangan) {
        form.action = `/admin/penyaluran/${id}`;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('modalTitle').textContent = 'Edit Penyaluran';

        document.getElementById('tanggal').value = tanggal;
        document.getElementById('nama').value = nama;
        document.getElementById('kategori').value = kategori;
        document.getElementById('jumlah').value = jumlah;
        document.getElementById('keterangan').value = keterangan ?? '';

        modal.classList.add('show');
    }

    function closeModal() {
        modal.classList.remove('show');
    }

    modal.addEventListener('click', function(event) {
        if (event.target === modal) closeModal();
    });

    @if($errors->any())
        modal.classList.add('show');
    @endif
</script>

</body>
</html>
