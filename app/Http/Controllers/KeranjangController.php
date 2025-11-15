<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Session;

class KeranjangController extends Controller
{
    // contoh method lain
    public function index()
    {
        // ...
    }

    // method add yang kamu buat
    public function add(Request $request): JsonResponse
    {
        $cart = Session::get('cart', []);

        $cart[] = [
            'id'    => $request->input('id'),
            'nama'  => $request->input('nama'),
            'harga' => $request->input('harga'),
        ];

        Session::put('cart', $cart);

        return response()->json([
            'message' => 'Produk dimasukkan ke keranjang',
            'cart'    => $cart,
        ]);
    }
}
