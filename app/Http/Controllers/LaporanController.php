<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'harian');
        $tanggal = $request->get('tanggal', now()->toDateString());
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);

        // Data Harian
        $transaksiHarian = Transaksi::with('detail')
            ->whereDate('Tanggal', $tanggal)
            ->get();

        $totalPenjualanHarian = $transaksiHarian->sum('Total_bayar');
        $totalTransaksiHarian = $transaksiHarian->count();
        $totalItemHarian = $transaksiHarian->sum(fn($t) => $t->detail->sum('Jumlah'));
        $rataRataHarian = $totalTransaksiHarian > 0 ? $totalPenjualanHarian / $totalTransaksiHarian : 0;

        // Data Bulanan
        $transaksiBulanan = Transaksi::with('detail')
            ->whereMonth('Tanggal', $bulan)
            ->whereYear('Tanggal', $tahun)
            ->get();

        $totalPenjualanBulanan = $transaksiBulanan->sum('Total_bayar');
        $totalTransaksiBulanan = $transaksiBulanan->count();
        $totalItemBulanan = $transaksiBulanan->sum(fn($t) => $t->detail->sum('Jumlah'));
        $rataRataBulanan = $totalTransaksiBulanan > 0 ? $totalPenjualanBulanan / $totalTransaksiBulanan : 0;

        return view('laporan.index', compact(
            'tab', 'tanggal', 'bulan', 'tahun',
            'transaksiHarian', 'totalPenjualanHarian', 'totalTransaksiHarian', 'totalItemHarian', 'rataRataHarian',
            'transaksiBulanan', 'totalPenjualanBulanan', 'totalTransaksiBulanan', 'totalItemBulanan', 'rataRataBulanan'
        ));
    }
}