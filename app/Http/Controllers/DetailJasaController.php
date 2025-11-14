<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jasa;

class DetailJasaController extends Controller
{
    public function show($id)
    {
        $jasa = Jasa::with(['variasi', 'bahan', 'warna'])->findOrFail($id);

        // Default kosong
        $bahanIsi = collect([]);
        $bahanCover = collect([]);

        // Jika ini Buku (id = 4)
        if ($jasa->id == 4) {

            $bahanIsi = $jasa->bahan->where('tipe', 'isi');
            $bahanCover = $jasa->bahan->where('tipe', 'cover');

        } else {

            // Untuk jasa lain → semua bahan dianggap "isi"
            $bahanIsi = $jasa->bahan;
        }

        return view('dashboard.detail-jasa', [
            'jasa' => $jasa,
            'bahanIsi' => $bahanIsi,
            'bahanCover' => $bahanCover,
        ]);
    }
}
