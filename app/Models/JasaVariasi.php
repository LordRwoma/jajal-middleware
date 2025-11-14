<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JasaVariasi extends Model
{
    use HasFactory;

    protected $table = 'jasa_variasi';

    protected $fillable = [
        'jasa_id',
        'nama_variasi',
        'harga'
    ];

    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'jasa_id');
    }
}
