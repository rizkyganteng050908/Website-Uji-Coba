<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $barangs = Barang::where('Stok', '>', 0)->get();
        $keranjang = session()->get('keranjang', []);
        $totalBayar = collect($keranjang)->sum('subtotal');

        return view('transaksi.index', compact('barangs', 'keranjang', 'totalBayar'));
    }

    public function tambahItem(Request $request)
    {
        $request->validate([
            'Id_barang' => 'required',
            'Jumlah' => 'required|numeric|min:1',
        ]);

        $barang = Barang::findOrFail($request->Id_barang);
        if ($barang->Stok < $request->Jumlah) {
            return back()->with('error', 'Stok barang tidak mencukupi!');
        }

        $keranjang = session()->get('keranjang', []);
        $keranjang[] = [
            'id_barang' => $barang->Id_barang,
            'nama_barang' => $barang->Nama_barang,
            'harga' => $barang->Harga,
            'jumlah' => $request->Jumlah,
            'subtotal' => $barang->Harga * $request->Jumlah,
        ];

        session()->put('keranjang', $keranjang);
        if ($request->filled('Nama_pembeli')) {
            session()->put('nama_pembeli', $request->Nama_pembeli);
        }

        return redirect()->route('transaksi.index');
    }

    public function hapusItem($index)
    {
        $keranjang = session()->get('keranjang', []);
        unset($keranjang[$index]);
        session()->put('keranjang', array_values($keranjang));

        return redirect()->route('transaksi.index');
    }

    public function simpan(Request $request)
    {
        $keranjang = session()->get('keranjang', []);
        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang belanja masih kosong!');
        }

        $totalBayar = collect($keranjang)->sum('subtotal');
        $uangPembeli = (int) $request->uang_pembeli;

        if ($uangPembeli < $totalBayar) {
            return back()->with('error', 'Uang pembayaran pembeli kurang dari total belanja!');
        }

        $kembalian = $uangPembeli - $totalBayar;
        $namaPembeli = $request->Nama_pembeli ?: session('nama_pembeli', 'Umum');
        $lastTransaksiId = null;

        DB::transaction(function () use ($keranjang, $namaPembeli, &$lastTransaksiId) {
            foreach ($keranjang as $item) {
                $transaksi = Transaksi::create([
                    'Id_user' => Auth::user()->Id_users,
                    'Id_barang' => $item['id_barang'],
                    'Nama_pembeli' => $namaPembeli,
                    'Tanggal' => now()->toDateString(),
                    'Total_bayar' => $item['subtotal'],
                ]);

                DetailTransaksi::create([
                    'Id_transaksi' => $transaksi->Id_transaksi,
                    'Jumlah' => $item['jumlah'],
                    'Subtotal' => $item['subtotal'],
                ]);

                $barang = Barang::find($item['id_barang']);
                $barang->decrement('Stok', $item['jumlah']);

                $lastTransaksiId = $transaksi->Id_transaksi;
            }
        });

        session()->flash('struk_data', [
            'pembeli' => $namaPembeli,
            'items' => $keranjang,
            'total' => $totalBayar,
            'uang_pembeli' => $uangPembeli,
            'kembalian' => $kembalian,
            'tanggal' => now()->format('d/m/Y H:i'),
            'kasir' => Auth::user()->Username,
        ]);

        session()->forget(['keranjang', 'nama_pembeli']);
        return redirect()->route('transaksi.struk', $lastTransaksiId);
    }

    public function struk($id)
    {
        $struk = session('struk_data');
        if (!$struk) {
            return redirect()->route('transaksi.index');
        }
        return view('transaksi.struk', compact('struk'));
    }
}