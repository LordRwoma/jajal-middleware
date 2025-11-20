<?php

namespace App\Http\Controllers;
use App\Models\Jasa;
use App\Models\Produk;


class DashboardController extends Controller
{
    public function index()
    {
        $jasa = Jasa::where('tersedia', 1)->take(6)->get();
        $produk = Produk::where('tersedia', 1)->take(6)->get();

    return view('dashboard.index', compact('jasa', 'produk'));
    }
}
