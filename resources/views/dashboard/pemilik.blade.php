@extends('layouts.app')

@section('content')
<h2 style="margin-bottom: 18px;">Dashboard Pemilik Toko</h2>

<div class="card" style="display: flex; align-items: center; gap: 16px;">
    <div style="font-size: 36px;">👤</div>
    <div>
        <h3>Selamat datang, Pemilik Toko!</h3>
        <p style="color: #555; font-size: 14px;">Kelola toko alat tulis Anda dengan mudah.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
    <a href="{{ route('barang.index') }}" class="card" style="text-decoration: none; color: inherit;">
        <h3>📦 Kelola Barang</h3>
        <p style="color: #555; font-size: 13px; margin-top: 6px;">Kelola data barang, stok, dan harga alat tulis.</p>
    </a>

    <a href="{{ route('transaksi.index') }}" class="card" style="text-decoration: none; color: inherit;">
        <h3>🛒 Transaksi Penjualan</h3>
        <p style="color: #555; font-size: 13px; margin-top: 6px;">Lakukan transaksi penjualan langsung dari dashboard pemilik.</p>
    </a>

    <a href="{{ route('laporan.index') }}" class="card" style="text-decoration: none; color: inherit;">
        <h3>📊 Lihat Laporan</h3>
        <p style="color: #555; font-size: 13px; margin-top: 6px;">Lihat laporan penjualan harian dan bulanan.</p>
    </a>
</div>
@endsection