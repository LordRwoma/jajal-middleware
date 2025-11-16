<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\RedirectResponse;
use App\Models\Order;
use App\Models\Keranjang;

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

    public function show()
    {
        return view('dashboard.checkout');
    }

    public function submit(Request $request): RedirectResponse
    {
        $sessionId = Session::getId();

        $keranjang = Keranjang::where('session_id', $sessionId)->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('dashboard.checkout')
                ->with('error', 'Keranjang kosong. Silakan pilih layanan terlebih dahulu.');
        }

        Keranjang::where('session_id', $sessionId)->delete();

        return redirect()->route('dashboard.checkout')
            ->with('checkout_success', 'Pesanan berhasil dibuat! Kami segera memprosesnya.')
            ->with('keranjang_cleared', true);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash,qris',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')->store('bukti-qris', 'public');
        }

        $order = Order::create($data);
        $order->order_code = sprintf('#ORD-%s-%03d', date('Y'), $order->id);
        $order->save();

        return redirect()->route('invoice.show', ['id' => $order->id]);
    }
}
