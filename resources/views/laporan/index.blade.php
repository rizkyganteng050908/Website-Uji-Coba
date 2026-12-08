@extends('layouts.app')

@section('content')
<h2 style="margin-bottom: 16px;">Lihat Laporan</h2>

<div style="display: flex; gap: 10px; margin-bottom: 16px;">
    <a href="{{ route('laporan.index', ['tab' => 'harian']) }}" class="btn {{ $tab == 'harian' ? 'btn-dark' : '' }}">Laporan Penjualan Harian</a>
    <a href="{{ route('laporan.index', ['tab' => 'bulanan']) }}" class="btn {{ $tab == 'bulanan' ? 'btn-dark' : '' }}">Laporan Penjualan Bulanan</a>
</div>

@if($tab == 'harian')
<div class="card">
    <form method="GET" action="{{ route('laporan.index') }}" style="display: flex; gap: 10px; align-items: center; margin-bottom: 16px;">
        <input type="hidden" name="tab" value="harian">
        <label>Pilih Tanggal:</label>
        <input type="date" name="tanggal" class="input" style="width: 180px;" value="{{ $tanggal }}">
        <button type="submit" class="btn">Tampilkan</button>
    </form>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 16px;">
        <div class="card">Total Penjualan<br><strong>Rp. {{ number_format($totalPenjualanHarian, 0, ',', '.') }}</strong></div>
        <div class="card">Total Transaksi<br><strong>{{ $totalTransaksiHarian }}</strong></div>
        <div class="card">Total Item Terjual<br><strong>{{ $totalItemHarian }}</strong></div>
        <div class="card">Rata-rata Transaksi<br><strong>Rp. {{ number_format($rataRataHarian, 0, ',', '.') }}</strong></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pembeli</th>
                <th>Total Item</th>
                <th>Total Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksiHarian as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->Tanggal }}</td>
                <td>{{ $t->Nama_pembeli }}</td>
                <td>{{ $t->detail->sum('Jumlah') }}</td>
                <td>Rp. {{ number_format($t->Total_bayar, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="card">
    <form method="GET" action="{{ route('laporan.index') }}" style="display: flex; gap: 10px; align-items: center; margin-bottom: 16px;">
        <input type="hidden" name="tab" value="bulanan">
        <select name="bulan" class="input" style="width: 150px;">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>Bulan {{ $m }}</option>
            @endfor
        </select>
        <input type="number" name="tahun" class="input" style="width: 120px;" value="{{ $tahun }}">
        <button type="submit" class="btn">Tampilkan</button>
        <button type="button" class="btn" onclick="window.print()">🖨️ Cetak Laporan</button>
    </form>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;">
        <div class="card">Total Penjualan<br><strong>Rp. {{ number_format($totalPenjualanBulanan, 0, ',', '.') }}</strong></div>
        <div class="card">Total Transaksi<br><strong>{{ $totalTransaksiBulanan }}</strong></div>
        <div class="card">Total Item Terjual<br><strong>{{ $totalItemBulanan }}</strong></div>
        <div class="card">Rata-rata Transaksi<br><strong>Rp. {{ number_format($rataRataBulanan, 0, ',', '.') }}</strong></div>
    </div>
</div>
@endif
@endsection