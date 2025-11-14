<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jasa;
use App\Models\Produk;

class KatalogController extends Controller
{
    public function index()
    {
        $jasa = Jasa::take(5)->get();
        $produk = Produk::take(5)->get();

        return view('dashboard.katalog', compact('jasa', 'produk'));
    }

    public function detailJasa($id)
    {
        $jasa = Jasa::with(['variasi', 'bahan', 'warna'])->findOrFail($id);

        return view('dashboard.detail-jasa', compact('jasa'));
    }

    public function produk()
    {
        $produk = Produk::all();
        return view('dashboard.produk', compact('produk'));
    }

    public function beli($id = null)
    {
        return redirect()->route('dashboard.checkout')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }
}
