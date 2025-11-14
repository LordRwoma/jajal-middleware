<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;

class KeranjangController extends Controller
{
    public function tambah(Request $req)
    {
        $req->validate([
            'jasa_id' => 'required|integer',
            'variasi_id' => 'required|integer',
            'bahan_id' => 'nullable|integer',
            'warna_id' => 'nullable|integer',
            'jumlah' => 'required|integer|min:1',
            'file' => 'nullable|file|max:50000'
        ]);

        $filePath = null;
        if ($req->hasFile('file')) {
            $filePath = $req->file('file')->store('uploads', 'public');
        }

        Keranjang::create([
            'jasa_id' => $req->jasa_id,
            'variasi_id' => $req->variasi_id,
            'bahan_id' => $req->bahan_id,
            'warna_id' => $req->warna_id,
            'jumlah' => $req->jumlah,
            'file_path' => $filePath,
            'total_harga' => $req->total_harga,
        ]);

        return redirect()->route('dashboard.keranjang')
            ->with('success', 'Berhasil ditambahkan ke keranjang!');
    }
}
=======
use Illuminate\Support\Facades\Session;

class KeranjangController extends Controller
{
    public function add(Request $request)
    {
        $cart = Session::get('cart', []);
        $cart[] = [
            'id' => $request->input('id'),
            'nama' => $request->input('nama'),
            'harga' => $request->input('harga'),
        ];
        Session::put('cart', $cart);

        return response()->json(['success' => true, 'message' => 'Produk ditambahkan ke keranjang!']);
    }
}

