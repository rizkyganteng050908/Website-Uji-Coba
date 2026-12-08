<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');
        if ($request->filled('cari')) {
            $query->where('Nama_barang', 'like', '%' . $request->cari . '%');
        }
        $barangs = $query->paginate(5);
        $kategoris = Kategori::all();

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Id_kategori' => 'required',
            'Nama_barang' => 'required',
            'Harga' => 'required|numeric',
            'Stok' => 'required|numeric',
        ]);

        Barang::create($request->only(['Id_kategori', 'Nama_barang', 'Harga', 'Stok']));
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($request->only(['Id_kategori', 'Nama_barang', 'Harga', 'Stok']));
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diubah');
    }

    public function destroy($id)
    {
        Barang::findOrFail($id)->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}