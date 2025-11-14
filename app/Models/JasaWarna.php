<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JasaWarna extends Model
{
    use HasFactory;

    protected $table = 'jasa_warna';

    protected $fillable = [
        'jasa_id',
        'nama_warna',
        'harga_tinta'
    ];

    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'jasa_id');
    }
}
