<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JasaBahan extends Model
{
    use HasFactory;

    protected $table = 'jasa_bahan';

    protected $fillable = [
        'jasa_id',
        'nama_bahan',
        'harga_bahan',
        'tipe'
    ];

    public function jasa()
    {
        return $this->belongsTo(Jasa::class);
    }
}
