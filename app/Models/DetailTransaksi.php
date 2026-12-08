<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'Id_detail_transaksi';
    public $timestamps = false;

    protected $fillable = ['Id_transaksi', 'Jumlah', 'Subtotal'];
}