<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Keranjang;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderDetail;
use App\Models\User;

use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show()
    {
        $query = Keranjang::with(['produk', 'varian', 'jasa', 'variasi', 'bahan_isi', 'bahan_cover', 'warna']);

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $keranjang = $query->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('dashboard.katalog')->with('error', 'Keranjang kosong.');
        }

        $subtotal = $keranjang->sum('harga_total');

        return view('dashboard.checkout', compact('keranjang', 'subtotal'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash,qris',
            'bukti' => 'required_if:payment_method,qris|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $sessionId = session()->getId();

        // 1️⃣ AMBIL keranjang (baik yang masih guest maupun yang sudah punya user_id)
        $keranjang = Keranjang::where(function ($q) use ($sessionId) {
            $q->where('session_id', $sessionId);
            if (Auth::check()) {
                $q->orWhere('user_id', Auth::id());
            }
        })
            ->get();

        if ($keranjang->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        // 2️⃣ BUAT / AMBIL USER BERDASARKAN NOMOR WA
        $user = User::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'name' => $validated['nama'],
                'email' => $validated['phone'] . '@siroma.local', // dummy, penting unik
                'password' => bcrypt(Str::random(32)),
                'role' => 'customer', // sesuaikan dengan sistemmu
            ]
        );

        // 3️⃣ AUTO LOGIN
        Auth::login($user);

        // 4️⃣ PINDAHKAN semua item keranjang session → user_id
        Keranjang::where('session_id', $sessionId)
            ->update([
                'user_id' => $user->id,
                'session_id' => null,
            ]);

        // reload keranjang sebagai milik user
        $keranjang = Keranjang::where('user_id', $user->id)->get();
        $subtotal = $keranjang->sum('harga_total');

        // 5️⃣ BUAT ORDER
        $order = Order::create([
            // kalau tabel orders punya user_id:
            // 'user_id'       => $user->id,

            'order_code' => 'ORD-' . strtoupper(Str::random(6)),
            'nama' => $validated['nama'],
            'phone' => $validated['phone'],
            'payment_method' => $validated['payment_method'],
            'status' => 'baru',
            'total' => $subtotal,
            'bukti' => null,
        ]);

        // 6️⃣ SIMPAN ITEM ORDER (produk & jasa) – bagian ini tetap sama kayak punyamu
        foreach ($keranjang as $item) {

            if ($item->id_produk) {
                $order->items()->create([
                    'produk_id' => $item->id_produk,
                    'varian_id' => $item->varian_id,
                    'qty' => $item->qty,
                    'harga' => $item->harga_satuan,
                    'jasa_id' => null,
                    'variasi_id' => null,
                    'bahan_isi_id' => null,
                    'bahan_cover_id' => null,
                    'warna_id' => null,
                ]);
            }

            if ($item->jasa_id) {
                $order->details()->create([
                    'jasa_id' => $item->jasa_id,
                    'variasi_id' => $item->variasi_id,
                    'bahan_isi_id' => $item->bahan_isi_id,
                    'bahan_cover_id' => $item->bahan_cover_id,
                    'warna_id' => $item->warna_id,
                    'file_path' => $item->file_path,
                    'qty' => $item->qty,
                    'harga_satuan' => $item->harga_satuan,
                    'harga_total' => $item->harga_total,
                ]);
            }
        }

        // 7️⃣ HANDLE UPLOAD BUKTI QRIS
        if ($validated['payment_method'] === 'qris' && $request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $ext = $file->getClientOriginalExtension();
            $fileName = 'payment-' . now()->timestamp . '-' . Str::random(12) . '.' . $ext;

            Storage::disk('s3')->put($fileName, file_get_contents($file->getRealPath()), [
                'visibility' => 'public',
                'ContentType' => $file->getMimeType(),
            ]);

            $order->bukti = $fileName;
            $order->save();
        }

        // 8️⃣ HAPUS KERANJANG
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
