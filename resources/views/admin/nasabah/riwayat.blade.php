<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Pengumpulan - Bank Sampah RW 04</title>

    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/nasabah.css'
    ])

    <style>
        .history-page {
            min-height: 100vh;
            padding: 40px;
            background: #f6f9f5;
            color: #20392b;
        }

        .history-container {
            max-width: 1200px;
            margin: auto;
        }

        .history-back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 25px;
            color: #28734b;
            font-weight: 700;
            text-decoration: none;
        }

        .history-back:hover { color: #123d2a; }

        .history-hero {
            padding: 32px;
            border-radius: 22px;
            color: white;
            background: linear-gradient(120deg, #123d2a, #28734b);
            margin-bottom: 25px;
        }

        .history-hero h1 {
            margin: 0 0 10px;
            font-size: clamp(25px, 4vw, 36px);
        }

        .history-hero p {
            margin: 5px 0;
            color: #e1eee3;
        }

        .history-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .history-stat {
            background: white;
            border: 1px solid #e7eee7;
            border-radius: 18px;
            padding: 23px;
            box-shadow: 0 5px 20px #163c2810;
        }

        .history-stat span {
            display: block;
            color: #718078;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .history-stat strong {
            font-size: 27px;
            color: #28734b;
        }

        .history-panel {
            background: white;
            border-radius: 20px;
            border: 1px solid #e7eee7;
            padding: 25px;
            box-shadow: 0 5px 20px #163c280c;
        }

        .history-panel h2 {
            font-size: 20px;
            margin: 0 0 20px;
        }

        .history-table-wrap { overflow-x: auto; }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .history-table th {
            padding: 15px;
            background: #edf5ee;
            color: #285b3e;
            text-align: left;
            font-size: 13px;
        }

        .history-table td {
            padding: 17px 15px;
            border-bottom: 1px solid #edf1ed;
            vertical-align: top;
            font-size: 14px;
        }

        .history-table tbody tr:hover { background: #f8fbf7; }

        .history-detail {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .history-chip {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 9px;
            background: #edf5ee;
            color: #285b3e;
            font-size: 12px;
            font-weight: 600;
        }

        .history-weight {
            font-weight: 700;
            color: #28734b;
            white-space: nowrap;
        }

        .history-empty {
            text-align: center;
            padding: 45px 15px !important;
            color: #718078;
        }

        .history-total {
            margin-top: 18px;
            padding: 17px;
            border-radius: 12px;
            background: #edf5ee;
            color: #285b3e;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media(max-width: 700px) {
            .history-page { padding: 22px 14px; }
            .history-hero { padding: 25px 20px; }
            .history-stats { grid-template-columns: 1fr; gap: 12px; }
            .history-stat { padding: 18px; }
            .history-stat strong { font-size: 23px; }
            .history-panel { padding: 17px 12px; }
        }
    </style>
</head>

<body>
@php
    $totalBeratKeseluruhan = $riwayat->sum(function ($item) {
        return $item->detailPengumpulans->sum('berat');
    });
@endphp

<main class="history-page">
    <div class="history-container">

        <a href="{{ url('/admin/nasabah') }}" class="history-back">
            ← Kembali ke Data Nasabah
        </a>

        <section class="history-hero">
            <h1>Riwayat Pengumpulan</h1>
            <p>Catatan pengambilan sampah dari rumah nasabah.</p>
            <p>
                <strong>{{ $nasabah->nama }}</strong>
                &nbsp;·&nbsp;
                {{ $nasabah->kode_nasabah }}
            </p>
            <p>
                Alamat: {{ $nasabah->alamat }}
                &nbsp;·&nbsp;
                RT {{ $nasabah->rt }}
            </p>
        </section>

        <section class="history-stats">
            <div class="history-stat">
                <span>Total Kunjungan Pengumpulan</span>
                <strong>{{ $riwayat->count() }}</strong>
            </div>

            <div class="history-stat">
                <span>Total Berat Sampah</span>
                <strong>{{ number_format($totalBeratKeseluruhan, 2, ',', '.') }} kg</strong>
            </div>

            <div class="history-stat">
                <span>Jenis Sampah Tercatat</span>
                <strong>
                    {{ $riwayat->flatMap(fn ($item) => $item->detailPengumpulans)
                        ->pluck('jenis_sampah_id')->unique()->count() }}
                </strong>
            </div>
        </section>

        <section class="history-panel">
            <h2>Daftar Riwayat Pengumpulan</h2>

            <div class="history-table-wrap">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Pengumpulan</th>
                            <th>Jenis Sampah dan Berat</th>
                            <th>Total Berat</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($riwayat as $index => $item)
                        @php
                            $totalBerat = $item->detailPengumpulans->sum('berat');
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pengumpulan)->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="history-detail">
                                    @foreach($item->detailPengumpulans as $detail)
                                        <span class="history-chip">
                                            {{ $detail->jenisSampah->nama ?? 'Jenis tidak tersedia' }}
                                            — {{ number_format((float) $detail->berat, 2, ',', '.') }} kg
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="history-weight">
                                {{ number_format($totalBerat, 2, ',', '.') }} kg
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="history-empty">
                                <div style="font-size:35px;margin-bottom:10px;">📋</div>
                                <strong>Belum Ada Riwayat Pengumpulan</strong>
                                <p>Belum ada sampah yang tercatat pernah diambil dari rumah nasabah ini.</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="history-total">
                <strong>Total seluruh sampah yang pernah dikumpulkan</strong>
                <strong>{{ number_format($totalBeratKeseluruhan, 2, ',', '.') }} kg</strong>
            </div>
        </section>
    </div>
</main>
</body>
</html>
