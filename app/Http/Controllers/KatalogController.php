<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jasa;
use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    public function index()
    {
        $jasa = Jasa::take(5)->get();
        $produk = Produk::where('tersedia', 1)
                ->take(5)
                ->get();

        return view('dashboard.katalog', compact('jasa', 'produk'));
    }

    public function detailJasa($id)
    {
        $jasa = Jasa::with(['variasi', 'bahan', 'warna'])->findOrFail($id);

        return view('dashboard.detail-jasa', compact('jasa'));
    }

    public function produk()
    {
            // Ambil semua kategori unik dari tabel produk
        $kategori = Produk::select('kategori')
        ->distinct()
        ->where('tersedia',1)
        ->whereNotNull('kategori')
        ->get();
        $produk = Produk::where('tersedia', 1)->paginate(8);
        return view('dashboard.produk', compact('produk', 'kategori'));
    }

    public function beli($id = null)
{
    // Pastikan user login
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $produk = Produk::where('id_produk', $id)->firstOrFail();


    // Masukkan ke keranjang user
    Keranjang::create([
        'user_id'      => Auth::id(),
        'produk_id'    => $produk->id_produk,
        'varian_id'    => null,    // karena tombol beli dari katalog tidak pilih varian
        'qty'          => 1,
        'harga_satuan' => $produk->harga,
        'harga_total'  => $produk->harga,
    ]);

    return redirect()
        ->route('dashboard.keranjang')
        ->with('success', 'Produk berhasil masuk ke keranjang!');
}



public function lacak()
{
    return view('dashboard.lacak-pesanan'); // view yang kamu kirim
}

public function lacakCari(Request $request)
{
    $request->validate([
        'kode' => 'required'
    ]);

    // cari berdasarkan order_code atau ID
    $order = Order::where('order_code', $request->kode)
                ->orWhere('id', $request->kode)
                ->with(['items.produk', 'items.varian', 'items.jasa', 'items.variasi', 'items.warna'])
                ->first();

    if (!$order) {
        return back()->with('error', 'Nomor pesanan tidak ditemukan.');
    }

    return view('dashboard.lacak-pesanan', ['orders' => [$order]]);
}

}


    