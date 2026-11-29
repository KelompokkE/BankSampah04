<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis Sampah - Bank Sampah RW 04</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-lg hidden md:flex flex-col">
        <div class="p-6 border-b">
            <div class="flex items-center gap-3">
                <div class="bg-green-600 text-white w-11 h-11 rounded-xl flex items-center justify-center">
                    <i class="fas fa-recycle text-xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-green-700">BANK SAMPAH</h1>
                    <p class="text-xs text-gray-500">RW 04 Management</p>
                </div>
            </div>
        </div>

        <nav class="p-4 space-y-2 flex-1">
            <p class="text-xs font-semibold text-gray-400 uppercase px-3 mb-3">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 hover:text-green-700">
                <i class="fas fa-chart-line w-5"></i> Dashboard
            </a>

            <a href="{{ route('admin.nasabah.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 hover:text-green-700">
                <i class="fas fa-users w-5"></i> Data Nasabah
            </a>

            <a href="{{ route('admin.jenis-sampah.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-100 text-green-700 font-semibold">
                <i class="fas fa-recycle w-5"></i> Jenis Sampah
            </a>

            <a href="{{ route('admin.penimbangan.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 hover:text-green-700">
                <i class="fas fa-weight-scale w-5"></i> Penimbangan
            </a>

            <a href="{{ route('admin.pengumpulan.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 hover:text-green-700">
                <i class="fas fa-truck w-5"></i> Pengumpulan
            </a>

            <a href="{{ route('admin.laporan-kegiatan.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 hover:text-green-700">
                <i class="fas fa-file-alt w-5"></i> Laporan Kegiatan
            </a>

            <a href="{{ route('admin.rekap-bulanan.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 hover:text-green-700">
                <i class="fas fa-calendar-alt w-5"></i> Rekap Bulanan
            </a>
        </nav>

        <div class="p-4 border-t">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50">
                    <i class="fas fa-sign-out-alt w-5"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white shadow-sm px-5 md:px-8 py-5 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">Jenis Sampah</h2>
                <p class="text-sm text-gray-500">Kelola kategori dan harga sampah per kilogram</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="font-semibold text-sm">Administrator</p>
                    <p class="text-xs text-gray-500">Pengelola Bank Sampah</p>
                </div>
                <div class="w-10 h-10 bg-green-100 text-green-700 rounded-full flex items-center justify-center">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </header>

        <div class="p-5 md:p-8">

            <!-- ALERT -->
            @if(session('success'))
                <div class="mb-5 p-4 rounded-xl bg-green-100 text-green-800 border border-green-200">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-100 text-red-700 border border-red-200">
                    <p class="font-semibold mb-1">Data belum berhasil disimpan:</p>
                    <ul class="list-disc ml-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- INTRO -->
            <div class="bg-gradient-to-r from-green-700 to-green-500 rounded-2xl p-6 md:p-8 text-white mb-7">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div>
                        <p class="text-green-100 text-sm mb-2">Pengelolaan Data</p>
                        <h3 class="text-2xl font-bold mb-2">Kategori Jenis Sampah</h3>
                        <p class="text-green-50 text-sm max-w-xl">
                            Atur jenis sampah dan harga per kilogram untuk mendukung proses penimbangan
                            serta pengelolaan bank sampah.
                        </p>
                    </div>
                    <div class="text-6xl opacity-30">
                        <i class="fas fa-recycle"></i>
                    </div>
                </div>
            </div>

            <!-- SUMMARY -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Total Jenis Sampah</p>
                            <h3 class="text-3xl font-bold mt-2">{{ $totalJenis }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Jenis Aktif</p>
                            <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $totalAktif }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-xl">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Jenis Nonaktif</p>
                            <h3 class="text-3xl font-bold text-red-500 mt-2">{{ $totalNonaktif }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-red-100 text-red-500 flex items-center justify-center text-xl">
                            <i class="fas fa-ban"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-5 md:p-6 border-b flex flex-col sm:flex-row justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-lg">Daftar Jenis Sampah</h3>
                        <p class="text-sm text-gray-500 mt-1">Informasi kategori dan harga sampah</p>
                    </div>

                    <button onclick="openAddModal()"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl text-sm font-semibold transition">
                        <i class="fas fa-plus mr-2"></i> Tambah Jenis Sampah
                    </button>
                </div>

                <div class="p-5 md:p-6">
                    <div class="mb-5">
                        <div class="relative max-w-sm">
                            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="searchInput"
                                   placeholder="Cari jenis sampah..."
                                   class="w-full pl-11 pr-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-4">No</th>
                                    <th class="px-4 py-4">Nama Jenis Sampah</th>
                                    <th class="px-4 py-4">Harga / Kg</th>
                                    <th class="px-4 py-4">Status</th>
                                    <th class="px-4 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody" class="divide-y divide-gray-100">

                                @forelse($jenisSampah as $item)
                                    <tr class="hover:bg-green-50/50 transition">
                                        <td class="px-4 py-4 text-gray-500">{{ $loop->iteration }}</td>

                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-green-100 text-green-700 flex items-center justify-center">
                                                    <i class="fas fa-recycle"></i>
                                                </div>
                                                <span class="font-semibold">{{ $item->nama }}</span>
                                            </div>
                                        </td>

                                        <td class="px-4 py-4 font-semibold text-gray-700">
                                            Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                                        </td>

                                        <td class="px-4 py-4">
                                            @if($item->aktif)
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4">
                                            <div class="flex justify-center items-center gap-2">

                                                <button
                                                    onclick="openEditModal(
                                                        {{ $item->id }},
                                                        @js($item->nama),
                                                        {{ $item->harga_per_kg }}
                                                    )"
                                                    class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200"
                                                    title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <form action="{{ route('admin.jenis-sampah.status', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin mengubah status jenis sampah ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="w-9 h-9 rounded-lg {{ $item->aktif ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-green-100 text-green-600 hover:bg-green-200' }}"
                                                            title="{{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                        <i class="fas {{ $item->aktif ? 'fa-ban' : 'fa-check' }}"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-12 text-gray-400">
                                            <i class="fas fa-box-open text-4xl mb-3"></i>
                                            <p>Belum ada data jenis sampah.</p>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <p class="text-center text-xs text-gray-400 mt-7">
                © {{ date('Y') }} Bank Sampah RW 04. Sistem Pengelolaan Bank Sampah.
            </p>

        </div>
    </main>
</div>

<!-- MODAL TAMBAH / EDIT -->
<div id="jenisModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">

        <div class="bg-green-700 text-white px-6 py-5 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-lg" id="modalTitle">Tambah Jenis Sampah</h3>
                <p class="text-green-100 text-xs mt-1">Lengkapi informasi jenis sampah</p>
            </div>
            <button onclick="closeModal()" class="text-white text-xl hover:text-green-200">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="jenisForm" method="POST" action="{{ route('admin.jenis-sampah.store') }}" class="p-6">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="mb-5">
                <label class="block text-sm font-semibold mb-2">Nama Jenis Sampah</label>
                <input type="text" name="nama" id="nama"
                       placeholder="Contoh: Plastik, Kertas, Kardus"
                       required maxlength="255"
                       class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold mb-2">Harga per Kilogram (Rp)</label>
                <input type="number" name="harga_per_kg" id="harga_per_kg"
                       placeholder="Contoh: 2500"
                       required min="0" step="any"
                       class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal()"
                        class="px-5 py-3 rounded-xl border text-gray-600 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-semibold">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('jenisModal');
    const form = document.getElementById('jenisForm');

    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Jenis Sampah';
        form.action = "{{ route('admin.jenis-sampah.store') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('nama').value = '';
        document.getElementById('harga_per_kg').value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditModal(id, nama, harga) {
        document.getElementById('modalTitle').innerText = 'Edit Jenis Sampah';
        form.action = `/admin/jenis-sampah/${id}`;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('nama').value = nama;
        document.getElementById('harga_per_kg').value = harga;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Pencarian data
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tableBody tr');

        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    // Tutup modal jika klik bagian luar
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });
</script>

</body>
</html>
