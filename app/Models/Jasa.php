<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jasa extends Model
{
    use HasFactory;

    protected $table = 'jasa';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'gambar',
    ];

    public function variasi()
    {
        return $this->hasMany(JasaVariasi::class, 'jasa_id');
    }

    public function bahan()
    {
        return $this->hasMany(JasaBahan::class, 'jasa_id');
    }

    public function warna()
    {
        return $this->hasMany(JasaWarna::class, 'jasa_id');
    }
}
