<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'Id_kategori';
    public $timestamps = false;

    protected $fillable = ['Nama_kategori'];

    public function barang()
    {
        return $this->hasMany(Barang::class, 'Id_kategori', 'Id_kategori');
    }
}