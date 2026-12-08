<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'Id_transaksi';
    public $timestamps = false;

    protected $fillable = ['Id_user', 'Id_barang', 'Nama_pembeli', 'Tanggal', 'Total_bayar'];

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class, 'Id_transaksi', 'Id_transaksi');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'Id_barang', 'Id_barang');
    }
}