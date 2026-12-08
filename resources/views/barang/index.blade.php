@extends('layouts.app')

@section('content')
<h2 style="margin-bottom: 16px;">Kelola Barang & Kategori</h2>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px;">
    <div class="card">
        <form method="GET" action="{{ route('barang.index') }}" style="display: flex; gap: 10px; margin-bottom: 14px;">
            <input type="text" name="cari" class="input" placeholder="Cari nama barang..." value="{{ request('cari') }}">
            <button type="submit" class="btn">Cari</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangs as $index => $b)
                <tr>
                    <td>{{ $barangs->firstItem() + $index }}</td>
                    <td>{{ $b->Nama_barang }}</td>
                    <td>{{ $b->kategori->Nama_kategori ?? '-' }}</td>
                    <td>Rp. {{ number_format($b->Harga, 0, ',', '.') }}</td>
                    <td>{{ $b->Stok }}</td>
                    <td style="display: flex; gap: 6px;">
                        <button type="button" class="btn" onclick="editBarang({{ $b->Id_barang }}, '{{ $b->Id_kategori }}', '{{ $b->Nama_barang }}', {{ $b->Harga }}, {{ $b->Stok }})">Ubah</button>
                        <form action="{{ route('barang.destroy', $b->Id_barang) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 12px;">{{ $barangs->links() }}</div>
    </div>

    <div>
        <!-- Form Tambah / Ubah Barang -->
        <div class="card">
            <h3 id="form-title" style="margin-bottom: 14px;">Tambah / Ubah Data Barang</h3>
            <form id="form-barang" action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div id="method-field"></div>

                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:4px; font-weight:600;">Kategori</label>
                    <select name="Id_kategori" id="Id_kategori" class="input" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->Id_kategori }}">{{ $k->Nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:4px; font-weight:600;">Nama Barang</label>
                    <input type="text" name="Nama_barang" id="Nama_barang" class="input" placeholder="Masukkan nama barang" required>
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:4px; font-weight:600;">Harga</label>
                    <input type="number" name="Harga" id="Harga" class="input" placeholder="Masukkan harga" required>
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display:block; margin-bottom:4px; font-weight:600;">Stok</label>
                    <input type="number" name="Stok" id="Stok" class="input" placeholder="Masukkan stok" required>
                </div>
                <div style="display: flex; gap: 10px;">
                    <button type="button" class="btn" onclick="resetForm()">Batal</button>
                    <button type="submit" class="btn btn-dark">Simpan</button>
                </div>
            </form>
        </div>

        <!-- Kelola Kategori Singkat -->
        <div class="card">
            <h3 style="margin-bottom: 12px;">Kelola Kategori</h3>
            <form action="{{ route('kategori.store') }}" method="POST" style="display: flex; gap: 8px; margin-bottom: 12px;">
                @csrf
                <input type="text" name="Nama_kategori" class="input" placeholder="Nama kategori baru..." required>
                <button type="submit" class="btn btn-dark">+ Tambah</button>
            </form>
            <ul style="list-style: none; font-size: 14px;">
                @foreach($kategoris as $k)
                <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid #eee;">
                    <span>{{ $k->Nama_kategori }}</span>
                    <form action="{{ route('kategori.destroy', $k->Id_kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:none; border:none; color:#dc3545; cursor:pointer; font-size:13px;">Hapus</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<script>
function editBarang(id, idKategori, nama, harga, stok) {
    document.getElementById('form-barang').action = '/barang/' + id;
    document.getElementById('method-field').innerHTML = '@method("PUT")';
    document.getElementById('Id_kategori').value = idKategori;
    document.getElementById('Nama_barang').value = nama;
    document.getElementById('Harga').value = harga;
    document.getElementById('Stok').value = stok;
}
function resetForm() {
    document.getElementById('form-barang').action = '{{ route("barang.store") }}';
    document.getElementById('method-field').innerHTML = '';
    document.getElementById('form-barang').reset();
}
</script>
@endsection