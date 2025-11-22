<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Keranjang;
use App\Models\Order;

use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $keranjang = Keranjang::with(['produk', 'varian', 'jasa', 'variasi', 'bahan_isi', 'bahan_cover', 'warna'])
            ->where('user_id', Auth::id())
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('dashboard.katalog')->with('error', 'Keranjang kosong.');
        }

        $subtotal = $keranjang->sum('harga_total');

        return view('dashboard.checkout', compact('keranjang', 'subtotal'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'nama'            => 'required|string|max:100',
            'phone'           => 'required|string|max:20',
            'payment_method'  => 'required|in:cash,qris',
            'bukti'           => 'required_if:payment_method,qris|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $keranjang = Keranjang::where('user_id', Auth::id())->get();
        if ($keranjang->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $subtotal = $keranjang->sum('harga_total');

        $order = Order::create([
            'order_code'     => 'ORD-' . strtoupper(Str::random(6)),
            'nama'           => $validated['nama'],
            'phone'          => $validated['phone'],
            'payment_method' => $validated['payment_method'],
            'status'         => 'baru',
            'total'          => $subtotal,
            'bukti'          => null,
        ]);

        foreach ($keranjang as $item) {
            $order->details()->create([
                'jasa_id'        => $item->jasa_id,
                'variasi_id'     => $item->variasi_id,
                'bahan_isi_id'   => $item->bahan_isi_id,
                'bahan_cover_id' => $item->bahan_cover_id,
                'warna_id'       => $item->warna_id,
                'file_path'      => $item->file_path,
                'qty'            => $item->qty,
                'harga_satuan'   => $item->harga_satuan,
                'harga_total'    => $item->harga_total,
            ]);
        }

        if ($validated['payment_method'] === 'qris' && $request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $ext  = $file->getClientOriginalExtension();
            $fileName = 'payment-' . now()->timestamp . '-' . Str::random(12) . '.' . $ext;

            Storage::disk('s3')->put($fileName, file_get_contents($file->getRealPath()), [
                'visibility' => 'public',
                'ContentType' => $file->getMimeType(),
            ]);

            $order->bukti = $fileName;
            $order->save();
        }

        foreach ($keranjang as $item) {
            $item->delete();
        }

        return redirect()->route('invoice.show', $order->id)
            ->with('checkout_success', 'Pesanan berhasil dibuat!');
    }

    protected function deleteStoredFile(?string $storedPath): void
    {
        if ($storedPath && Storage::disk('s3')->exists($storedPath)) {
            Storage::disk('s3')->delete($storedPath);
        }
    }
}
