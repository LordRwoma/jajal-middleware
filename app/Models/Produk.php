<?php

namespace App\Models;


=======
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'nama_produk',
        'deskripsi',
        'kategori_id',
        'gambar',
        'tersedia',
    ];


    // Relasi ke varian
    public function varian()
    {
        return $this->hasMany(VarianProduk::class, 'produk_id', 'id_produk');
    }
=======
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'gambar'
    ];

}
