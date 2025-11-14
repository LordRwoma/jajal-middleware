<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';

    protected $fillable = [
        'jasa_id',
        'variasi_id',
        'bahan_id',
        'warna_id',
        'jumlah',
        'file_path',
        'total_harga',
    ];

    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'jasa_id');
    }

    public function variasi()
    {
        return $this->belongsTo(JasaVariasi::class, 'variasi_id');
    }

    public function bahan()
    {
        return $this->belongsTo(JasaBahan::class, 'bahan_id');
    }

    public function warna()
    {
        return $this->belongsTo(JasaWarna::class, 'warna_id');
    }
}