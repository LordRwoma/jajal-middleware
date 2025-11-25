<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class LacakPesananController extends Controller
{
    public function index()
    {
        // halaman awal lacak pesanan (tanpa data)
        return view('dashboard.lacak-pesanan', [
            'orders' => []
        ]);
    }

    public function cari(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
        ]);

        $kode = $request->kode;

        // 🔥 S A M A K A N   D E N G A N   I N V O I C E C O N T R O L L E R
        $orders = Order::with([
                'items.produk',
                'items.varian',
                'details.jasa',
                'details.variasi',
                'details.bahanIsi',
                'details.bahanCover',
                'details.warna',
            ])
            ->where('order_code', $kode)
            // kalau mau boleh ditambah pencarian lain, misal by phone / nama:
            // ->orWhere('phone', $kode)
            ->latest()
            ->get();

        if ($orders->isEmpty()) {
            return back()
                ->with('error', 'Pesanan dengan kode tersebut tidak ditemukan.')
                ->withInput();
        }

        return view('dashboard.lacak-pesanan', compact('orders'));
    }
}
