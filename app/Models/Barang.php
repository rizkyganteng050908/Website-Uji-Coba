<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'Id_barang';
    public $timestamps = false;

    protected $fillable = ['Id_kategori', 'Nama_barang', 'Harga', 'Stok'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'Id_kategori', 'Id_kategori');
    }
}