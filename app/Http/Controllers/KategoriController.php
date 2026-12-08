<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['Nama_kategori' => 'required']);
        Kategori::create(['Nama_kategori' => $request->Nama_kategori]);
        return redirect()->route('barang.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('barang.index')->with('success', 'Kategori berhasil dihapus');
    }
}