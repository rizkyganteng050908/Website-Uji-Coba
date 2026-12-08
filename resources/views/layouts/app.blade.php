<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir Alat Tulis</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; }
        body { background: #f8f9fa; color: #222; }
        .topbar { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 14px 24px; border-bottom: 1px solid #ddd; }
        .brand { font-weight: bold; font-size: 16px; display: flex; align-items: center; gap: 10px; }
        .container { display: flex; min-height: calc(100vh - 57px); }
        .sidebar { width: 230px; background: #fff; border-right: 1px solid #ddd; padding: 20px 12px; display: flex; flex-direction: column; gap: 8px; }
        .sidebar a, .sidebar button { display: flex; align-items: center; gap: 10px; padding: 12px 14px; text-decoration: none; color: #333; border-radius: 8px; font-size: 14px; border: 1px solid transparent; background: none; cursor: pointer; width: 100%; text-align: left; }
        .sidebar a.active { background: #f1f3f5; border-color: #ccc; font-weight: 600; }
        .sidebar a:hover, .sidebar button:hover { background: #f8f9fa; }
        .main { flex: 1; padding: 28px; }
        .card { background: #fff; border: 1px solid #ccc; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        .btn { padding: 9px 16px; border-radius: 6px; border: 1px solid #333; background: #fff; cursor: pointer; font-weight: 500; font-size: 14px; }
        .btn-dark { background: #222; color: #fff; }
        .input { width: 100%; padding: 9px 12px; border: 1px solid #bbb; border-radius: 6px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ddd; padding: 10px 12px; text-align: left; font-size: 14px; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="brand">🖊️ SISTEM KASIR ALAT TULIS</div>
        <div>👤 {{ ucfirst(Auth::user()->Username) }} ({{ ucfirst(Auth::user()->Role) }})</div>
    </div>
    <div class="container">
        <aside class="sidebar">
            @php $isOwner = in_array(strtolower(Auth::user()->Role), ['admin', 'pemilik']); @endphp

            @if($isOwner)
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
                <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">📦 Kelola Barang</a>
                <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">🛒 Transaksi Penjualan</a>
                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">📊 Lihat Laporan</a>
            @else
                <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">🛒 Transaksi</a>
            @endif

            <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px;">
                @csrf
                <button type="submit">🚪 Logout</button>
            </form>
        </aside>
        <main class="main">
            @if(session('success'))
                <div style="background:#d4edda; padding:10px 15px; border-radius:6px; margin-bottom:15px;">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div style="background:#f8d7da; padding:10px 15px; border-radius:6px; margin-bottom:15px;">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>