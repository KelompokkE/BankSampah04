<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Bulanan - Bank Sampah RW 04</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 25px;
            background: #f4f7f6;
            color: #263238;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header, .panel, .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .header h1 {
            margin-top: 0;
        }

        .filter {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: end;
        }

        .filter div {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        input, select, button, .back {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            background: #16834a;
            color: white;
            border: none;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            text-decoration: none;
            color: #263238;
            margin-bottom: 15px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 15px;
        }

        .card h3 {
            font-size: 15px;
            color: #607d8b;
            margin-top: 0;
        }

        .number {
            font-size: 25px;
            font-weight: bold;
            color: #16834a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border-bottom: 1px solid #e5e5e5;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #edf5ef;
        }

        .empty {
            color: #777;
            padding: 15px 0;
        }

        @media (max-width: 600px) {
            body { padding: 12px; }
            .panel { overflow-x: auto; }
        }
    </style>
</head>
<body>
<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">
        &larr; Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>Rekap Bulanan Bank Sampah RW 04</h1>
        <p>Ringkasan otomatis berdasarkan transaksi yang telah dimasukkan pengelola.</p>

        <form method="GET" action="{{ route('admin.rekap-bulanan.index') }}" class="filter">
            <div>
                <label for="bulan">Pilih Bulan</label>
                <select name="bulan" id="bulan">
                    @foreach ([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                        4 => 'April', 5 => 'Mei', 6 => 'Juni',
                        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                        10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ] as $nomor => $nama)
                        <option value="{{ $nomor }}" {{ $bulan == $nomor ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tahun">Pilih Tahun</label>
                <input type="number" name="tahun" id="tahun"
                       value="{{ $tahun }}" min="2000" max="2100">
            </div>

            <button type="submit">Tampilkan Rekap</button>
        </form>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Transaksi Pengumpulan</h3>
            <div class="number">{{ $rekap['pengumpulan']['jumlah_transaksi'] }}</div>
            <p>Total berat: {{ number_format($rekap['pengumpulan']['total_berat'], 2, ',', '.') }} kg</p>
        </div>

        <div class="card">
            <h3>Transaksi Penimbangan</h3>
            <div class="number">{{ $rekap['penimbangan']['jumlah_transaksi'] }}</div>
            <p>Total berat: {{ number_format($rekap['penimbangan']['total_berat'], 2, ',', '.') }} kg</p>
        </div>

        <div class="card">
            <h3>Nilai Penimbangan</h3>
            <div class="number" style="font-size:21px">
                Rp {{ number_format($rekap['penimbangan']['total_nilai'], 0, ',', '.') }}
            </div>
            <p>Nilai berdasarkan harga saat penimbangan.</p>
        </div>
    </div>

    <div class="panel">
        <h2>Rincian Pengumpulan</h2>
        @if ($rekap['pengumpulan']['rincian']->isEmpty())
            <p class="empty">Belum ada data pengumpulan pada bulan ini.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jenis Sampah</th>
                        <th>Total Berat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekap['pengumpulan']['rincian'] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="panel">
        <h2>Rincian Penimbangan</h2>
        @if ($rekap['penimbangan']['rincian']->isEmpty())
            <p class="empty">Belum ada data penimbangan pada bulan ini.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jenis Sampah</th>
                        <th>Total Berat</th>
                        <th>Total Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekap['penimbangan']['rincian'] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
                            <td>Rp {{ number_format($item->total_nilai, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="panel">
        <h2>Penyaluran Hasil</h2>
        <p class="empty">
            Fitur rekap penyaluran akan tersedia setelah modul Penyaluran Hasil selesai dikembangkan.
        </p>
    </div>

</div>
</body>
</html>
