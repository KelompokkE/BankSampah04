<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penimbangan | Bank Sampah RW 04</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .sidebar { width: 250px; }
        .main-content { margin-left: 250px; }
        .nav-link { transition: .2s; }
        .nav-link:hover, .nav-active { background: #e7f5eb; color: #15803d; }
        .modal-bg { background: rgba(15, 23, 42, .55); }
        @media(max-width: 850px) {
            .sidebar { width: 75px; }
            .sidebar .nav-text, .sidebar .brand-text { display: none; }
            .main-content { margin-left: 75px; }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800">

<div class="min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar fixed inset-y-0 left-0 z-30 bg-white border-r border-slate-200 p-5">
        <div class="flex items-center gap-3 mb-10">
            <div class="w-11 h-11 rounded-xl bg-green-700 text-white flex items-center justify-center font-extrabold text-lg">
                EV
            </div>
            <div class="brand-text">
                <h1 class="font-extrabold text-slate-800">Bank Sampah</h1>
                <p class="text-xs text-slate-500">RW 04 Management</p>
            </div>
        </div>

        <p class="nav-text text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Menu Utama</p>

        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600">
                <span>▦</span><span class="nav-text text-sm font-semibold">Dashboard</span>
            </a>

            <a href="{{ route('admin.nasabah.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600">
                <span>♙</span><span class="nav-text text-sm font-semibold">Data Nasabah</span>
            </a>

            <a href="{{ route('admin.jenis-sampah.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600">
                <span>♻</span><span class="nav-text text-sm font-semibold">Jenis Sampah</span>
            </a>

            <a href="{{ route('admin.penimbangan.index') }}" class="nav-link nav-active flex items-center gap-3 px-4 py-3 rounded-xl">
                <span>⚖</span><span class="nav-text text-sm font-bold">Penimbangan</span>
            </a>

            <a href="{{ route('admin.pengumpulan.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600">
                <span>♧</span><span class="nav-text text-sm font-semibold">Pengumpulan</span>
            </a>

            <a href="{{ route('admin.laporan-kegiatan.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600">
                <span>▤</span><span class="nav-text text-sm font-semibold">Laporan Kegiatan</span>
            </a>

            <a href="{{ route('admin.rekap-bulanan.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600">
                <span>▥</span><span class="nav-text text-sm font-semibold">Rekap Bulanan</span>
            </a>
        </nav>

        <div class="absolute bottom-5 left-5 right-5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50">
                    <span>⇥</span><span class="nav-text text-sm font-semibold">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content p-5 md:p-8">

        <!-- HEADER -->
        <header class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <p class="text-sm text-slate-500">Dashboard / Penimbangan</p>
                <h2 class="text-2xl font-extrabold mt-1">Data Penimbangan</h2>
                <p class="text-sm text-slate-500 mt-1">Kelola transaksi penimbangan sampah Bank Sampah RW 04.</p>
            </div>

            <button onclick="openAddModal()"
                class="bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl font-bold text-sm shadow-lg shadow-green-100">
                + Tambah Penimbangan
            </button>
        </header>

        <!-- FLASH MESSAGE -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-green-100 text-green-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-700 text-sm">
                <p class="font-bold mb-1">Data belum berhasil diproses:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- SUMMARY -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Total Transaksi</p>
                        <h3 class="text-3xl font-extrabold mt-2">{{ $totalTransaksi }}</h3>
                        <p class="text-xs text-slate-400 mt-2">Seluruh transaksi penimbangan</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 text-green-700 rounded-xl flex items-center justify-center text-2xl">▤</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Total Berat Sampah</p>
                        <h3 class="text-3xl font-extrabold mt-2">{{ number_format($totalBerat, 2, ',', '.') }} <span class="text-base">kg</span></h3>
                        <p class="text-xs text-slate-400 mt-2">Akumulasi berat sampah</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center text-2xl">⚖</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-slate-500 font-medium">Total Nilai Penimbangan</p>
                        <h3 class="text-2xl font-extrabold mt-2">Rp {{ number_format($totalNilai, 0, ',', '.') }}</h3>
                        <p class="text-xs text-slate-400 mt-2">Akumulasi nilai transaksi</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-xl flex items-center justify-center text-2xl">Rp</div>
                </div>
            </div>

        </section>

        <!-- TABLE -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

            <div class="p-6 flex flex-wrap justify-between items-center gap-4 border-b border-slate-100">
                <div>
                    <h3 class="font-extrabold text-lg">Riwayat Penimbangan</h3>
                    <p class="text-sm text-slate-500 mt-1">Daftar seluruh transaksi penimbangan sampah.</p>
                </div>

                <input type="text" id="searchInput"
                    placeholder="Cari jenis sampah..."
                    class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-green-500 w-full md:w-64">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[850px]">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Jenis Sampah</th>
                            <th class="px-6 py-4">Berat</th>
                            <th class="px-6 py-4">Harga / Kg</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tableBody" class="divide-y divide-slate-100 text-sm">
                        @forelse($penimbangan as $item)
                            <tr class="hover:bg-green-50/50">
                                <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $item->tanggal->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4 font-bold text-slate-700">
                                    {{ $item->jenisSampah->nama ?? 'Jenis tidak tersedia' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ number_format($item->berat, 2, ',', '.') }} kg
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 font-bold text-green-700 whitespace-nowrap">
                                    Rp {{ number_format($item->total, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <button
                                            onclick="openEditModal(
                                                '{{ $item->id }}',
                                                '{{ $item->tanggal->format('Y-m-d') }}',
                                                '{{ $item->jenis_sampah_id }}',
                                                '{{ $item->berat }}',
                                                '{{ $item->harga_per_kg }}'
                                            )"
                                            class="px-3 py-2 rounded-lg bg-amber-100 text-amber-700 font-bold hover:bg-amber-200">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.penimbangan.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-2 rounded-lg bg-red-100 text-red-600 font-bold hover:bg-red-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    <div class="text-4xl mb-3">⚖</div>
                                    <p class="font-bold text-slate-600">Belum ada data penimbangan</p>
                                    <p class="text-xs mt-1">Silakan tambahkan transaksi pertama.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <p class="text-xs text-slate-400 text-center mt-6">
            Bank Sampah RW 04 · Sistem Informasi Pengelolaan Sampah
        </p>

    </main>
</div>

<!-- MODAL TAMBAH / EDIT -->
<div id="formModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 modal-bg">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">

        <div class="p-6 bg-green-700 text-white flex justify-between items-center">
            <div>
                <h3 id="modalTitle" class="font-extrabold text-xl">Tambah Penimbangan</h3>
                <p class="text-green-100 text-xs mt-1">Lengkapi informasi transaksi.</p>
            </div>
            <button onclick="closeModal()" class="text-2xl hover:text-green-200">&times;</button>
        </div>

        <form id="penimbanganForm" action="{{ route('admin.penimbangan.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div>
                <label class="block text-sm font-bold mb-2">Tanggal Penimbangan</label>
                <input type="date" name="tanggal" id="tanggal" required
                    value="{{ date('Y-m-d') }}"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-sm font-bold mb-2">Jenis Sampah</label>
                <select name="jenis_sampah_id" id="jenis_sampah_id" required
                    onchange="updatePrice()"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Pilih jenis sampah</option>
                    @foreach($jenisSampah as $jenis)
                        <option value="{{ $jenis->id }}" data-price="{{ $jenis->harga_per_kg }}">
                            {{ $jenis->nama }} - Rp {{ number_format($jenis->harga_per_kg, 0, ',', '.') }}/kg
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold mb-2">Berat Sampah (Kg)</label>
                <input type="number" name="berat" id="berat" min="0.01" step="0.01" required
                    oninput="calculateTotal()"
                    placeholder="Contoh: 5.5"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="bg-slate-50 p-4 rounded-xl">
                    <p class="text-xs text-slate-500">Harga per Kg</p>
                    <p id="hargaPreview" class="font-extrabold mt-1">Rp 0</p>
                </div>

                <div class="bg-green-50 p-4 rounded-xl">
                    <p class="text-xs text-green-700">Total Harga</p>
                    <p id="totalPreview" class="font-extrabold text-green-700 mt-1">Rp 0</p>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal()"
                    class="flex-1 border border-slate-200 rounded-xl py-3 font-bold text-slate-600 hover:bg-slate-50">
                    Batal
                </button>

                <button type="submit"
                    class="flex-1 bg-green-700 text-white rounded-xl py-3 font-bold hover:bg-green-800">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('formModal');
    const form = document.getElementById('penimbanganForm');
    const jenisSelect = document.getElementById('jenis_sampah_id');

    function formatRupiah(number) {
        return 'Rp ' + Number(number || 0).toLocaleString('id-ID', {
            maximumFractionDigits: 0
        });
    }

    function updatePrice() {
        const selected = jenisSelect.options[jenisSelect.selectedIndex];
        const price = Number(selected?.dataset.price || 0);

        document.getElementById('hargaPreview').textContent = formatRupiah(price);
        calculateTotal();
    }

    function calculateTotal() {
        const selected = jenisSelect.options[jenisSelect.selectedIndex];
        const price = Number(selected?.dataset.price || 0);
        const weight = Number(document.getElementById('berat').value || 0);

        document.getElementById('totalPreview').textContent =
            formatRupiah(price * weight);
    }

    function openAddModal() {
        form.reset();
        form.action = "{{ route('admin.penimbangan.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('tanggal').value = new Date().toISOString().slice(0, 10);
        document.getElementById('modalTitle').textContent = 'Tambah Penimbangan';
        document.getElementById('hargaPreview').textContent = 'Rp 0';
        document.getElementById('totalPreview').textContent = 'Rp 0';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(id, tanggal, jenisId, berat, harga) {
        form.action = `/admin/penimbangan/${id}`;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('tanggal').value = tanggal;
        document.getElementById('berat').value = berat;
        document.getElementById('modalTitle').textContent = 'Edit Penimbangan';

        jenisSelect.value = jenisId;

        // Jika jenis lama sudah tidak aktif, tambahkan pilihan sementara
        if (jenisSelect.value !== String(jenisId)) {
            const option = document.createElement('option');
            option.value = jenisId;
            option.textContent = 'Jenis sampah lama (nonaktif)';
            option.dataset.price = harga;
            option.selected = true;
            jenisSelect.appendChild(option);
        }

        updatePrice();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('searchInput').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('#tableBody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });

    @if($errors->any())
        openAddModal();
    @endif
</script>

</body>
</html>
