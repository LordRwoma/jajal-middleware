<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use App\Models\Keranjang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $sessionId = Session::getId();

        $keranjang = Keranjang::with(['jasa', 'variasi', 'bahan_isi', 'bahan_cover', 'warna'])
            ->where('session_id', $sessionId)
            ->get();

        $subtotal = $keranjang->sum('harga_total');

        return view('dashboard.checkout', compact('keranjang', 'subtotal'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $sessionId = Session::getId();

        $keranjang = Keranjang::where('session_id', $sessionId)->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('dashboard.checkout')
                ->with('error', 'Keranjang kosong. Silakan pilih layanan terlebih dahulu.');
        }

        // TODO: save order header & detail here if needed.

        Keranjang::where('session_id', $sessionId)->delete();

        return redirect()->route('dashboard.checkout')
            ->with('checkout_success', 'Pesanan berhasil dibuat! Kami segera memprosesnya.')
            ->with('keranjang_cleared', true);
    }
}
