@extends('layouts.app')

@section('content')
<h2 style="margin-bottom: 16px;">Transaksi Penjualan</h2>

<div class="card">
    <form action="{{ route('transaksi.tambah') }}" method="POST">
        @csrf
        <div style="margin-bottom: 14px; max-width: 350px;">
            <label style="display:block; margin-bottom:6px; font-weight:600;">Nama Pembeli</label>
            <input type="text" name="Nama_pembeli" id="input_pembeli" class="input" placeholder="Masukkan nama pembeli" value="{{ session('nama_pembeli') }}" required>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 12px; align-items: end;">
            <div>
                <label style="display:block; margin-bottom:6px; font-weight:600;">Nama Barang</label>
                <select name="Id_barang" id="select_barang" class="input" onchange="updateHarga()" required>
                    <option value="" data-harga="0">-- Pilih barang --</option>
                    @foreach($barangs as $b)
                        <option value="{{ $b->Id_barang }}" data-harga="{{ $b->Harga }}">{{ $b->Nama_barang }} (Stok: {{ $b->Stok }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; margin-bottom:6px; font-weight:600;">Harga</label>
                <input type="text" id="display_harga" class="input" value="Rp. 0" readonly style="background:#f8f9fa;">
            </div>
            <div>
                <label style="display:block; margin-bottom:6px; font-weight:600;">Jumlah</label>
                <input type="number" name="Jumlah" class="input" value="1" min="1" required>
            </div>
            <button type="submit" class="btn btn-dark">+ Tambah</button>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($keranjang as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['nama_barang'] }}</td>
                <td>Rp. {{ number_format($item['harga'], 0, ',', '.') }}</td>
                <td>{{ $item['jumlah'] }}</td>
                <td>Rp. {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                <td>
                    <a href="{{ route('transaksi.hapus', $index) }}" class="btn" style="padding:5px 10px;">🗑️</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #777; padding: 20px;">Belum ada barang ditambahkan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Bagian Pembayaran & Kembalian Otomatis -->
    <form action="{{ route('transaksi.simpan') }}" method="POST" style="margin-top: 24px; border-top: 1px solid #eee; padding-top: 20px;">
        @csrf
        <input type="hidden" name="Nama_pembeli" id="hidden_pembeli" value="{{ session('nama_pembeli') }}">
        <input type="hidden" id="total_bayar_raw" value="{{ $totalBayar }}">

        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <label style="font-weight: 600;">Total Bayar:</label>
                <input type="text" class="input" style="width: 220px; font-weight: bold; background: #f8f9fa; text-align: right;" value="Rp. {{ number_format($totalBayar, 0, ',', '.') }}" readonly>
            </div>

            <div style="display: flex; align-items: center; gap: 16px;">
                <label style="font-weight: 600;">Uang Pembeli (Rp):</label>
                <input type="number" name="uang_pembeli" id="uang_pembeli" class="input" style="width: 220px; text-align: right;" placeholder="0" min="{{ $totalBayar }}" oninput="hitungKembalian()" required>
            </div>

            <div style="display: flex; align-items: center; gap: 16px;">
                <label style="font-weight: 600;">Kembalian:</label>
                <input type="text" id="display_kembalian" class="input" style="width: 220px; font-weight: bold; background: #e9ecef; text-align: right;" value="Rp. 0" readonly>
            </div>

            <button type="submit" id="btn_simpan" class="btn btn-dark" style="margin-top: 8px; padding: 11px 22px;" onclick="document.getElementById('hidden_pembeli').value = document.getElementById('input_pembeli').value;">
                🖨️ Simpan & Cetak Struk
            </button>
        </div>
    </form>
</div>

<script>
function updateHarga() {
    const select = document.getElementById('select_barang');
    const harga = select.options[select.selectedIndex].getAttribute('data-harga') || 0;
    document.getElementById('display_harga').value = 'Rp. ' + Number(harga).toLocaleString('id-ID');
}

function hitungKembalian() {
    const total = Number(document.getElementById('total_bayar_raw').value) || 0;
    const uang = Number(document.getElementById('uang_pembeli').value) || 0;
    const selisih = uang - total;
    const display = document.getElementById('display_kembalian');

    if (uang === 0) {
        display.value = 'Rp. 0';
        display.style.color = '#222';
    } else if (selisih < 0) {
        display.value = 'Kurang Rp. ' + Math.abs(selisih).toLocaleString('id-ID');
        display.style.color = '#dc3545';
    } else {
        display.value = 'Rp. ' + selisih.toLocaleString('id-ID');
        display.style.color = '#198754';
    }
}
</script>
@endsection