<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laporan Kegiatan') - Bank Sampah RW 04</title>
    @vite([
        'resources/css/dashboard-admin.css',
        'resources/js/dashboard-admin.js',
        'resources/css/laporan-kegiatan.css',
        'resources/js/laporan-kegiatan.js'
    ])
</head>
<body class="laporan-page">
    <div class="admin-scroll-progress" aria-hidden="true"></div>

    <aside class="sidebar">
        <div class="logo">EV</div>
        <a href="{{ route('admin.dashboard') }}" class="menu-item"><span>⌂</span>Home</a>
        <a href="{{ route('admin.nasabah.index') }}" class="menu-item"><span>♙</span>Nasabah</a>
        <a href="{{ route('admin.jenis-sampah.index') }}" class="menu-item"><span>♻</span>Jenis Sampah</a>
        <a href="{{ route('admin.pengumpulan.index') }}" class="menu-item"><span>♻</span>Kumpul</a>
        <a href="{{ route('admin.penimbangan.index') }}" class="menu-item"><span>⚖</span>Timbang</a>
        <a href="{{ route('admin.rekap-bulanan.index') }}" class="menu-item"><span>▣</span>Rekap</a>
        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-icon" title="Keluar">⇥</button>
            </form>
        </div>
    </aside>

    <main class="laporan-main">
        @yield('content')
        <footer class="laporan-footer">
            © {{ date('Y') }} Bank Sampah RW 04 Cikokol.
            Bersama menjaga lingkungan yang lebih bersih.
        </footer>
    </main>

    <div class="laporan-toast" id="laporanToast" role="status" aria-live="polite">
        @if(session('success'))
            {{ session('success') }}
        @endif
    </div>

    @stack('scripts')
</body>
</html>
