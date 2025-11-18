<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\RedirectResponse;
use App\Models\Order;
use App\Models\Keranjang;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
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
        // pastikan user login
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userId = Auth::id();

        // ambil keranjang user beserta relasi yang diperlukan
        $keranjang = Keranjang::with(['produk', 'varian', 'jasa', 'variasi', 'bahan_isi', 'bahan_cover', 'warna'])
            ->where('user_id', $userId)
            ->get();

        // subtotal: jumlah semua harga_total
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

        Keranjang::where('session_id', $sessionId)->delete();

        return redirect()->route('dashboard.checkout')
            ->with('checkout_success', 'Pesanan berhasil dibuat! Kami segera memprosesnya.')
            ->with('keranjang_cleared', true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'phone' => 'required',
            'payment_method' => 'required|in:cash,qris',
            'bukti' => 'nullable|image|max:2048'
        ]);

        $keranjang = Keranjang::where('user_id', auth()->id())->get();
        if ($keranjang->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        // Upload bukti QRIS
        $buktiPath = null;
        if ($request->payment_method === 'qris' && $request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti', 'public');
        }

        // Create Order
        $order = Order::create([
            'nama' => $request->nama,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'bukti' => $buktiPath,
            'order_code' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'baru',
        ]);

        // Create Order Items
        foreach ($keranjang as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'produk_id' => $item->id_produk,
                'varian_id' => $item->varian_id,
                'qty' => $item->qty,
                'harga' => $item->harga_total,
            ]);
        }

        // Kosongkan keranjang
        Keranjang::where('user_id', auth()->id())->delete();

        return redirect()->route('dashboard.katalog')
            ->with('checkout_success', 'Pesanan berhasil dibuat!');
    }

}
