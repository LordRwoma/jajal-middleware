<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // ============================
    // INDEX (Halaman kelola pesanan)
    // ============================
    public function index()
    {
        return view('admin.kelolapesanan', [
            'baru'   => Order::where('status', 'baru')->with('details')->withCount('details')->latest()->get(),
            'proses' => Order::where('status', 'proses')->with('details')->withCount('details')->latest()->get(),
            'ambil'  => Order::where('status', 'siap')->with('details')->withCount('details')->latest()->get(),
            'selesai'=> Order::where('status', 'selesai')->with('details')->withCount('details')->latest()->get(),
        ]);
    }

    // ============================
    // BUAT PESANAN BARU
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'nama'            => 'required|string',
            'phone'           => 'required|string',
            'payment_method'  => 'required|in:cash,qris',
            'bukti' => 'nullable|image|max:2048'

        ]);

        // generate kode unik
        $orderCode = 'ORD-' . strtoupper(substr(uniqid(), -6));

            // SIMPAN GAMBAR BUKTI (JIKA ADA)
        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti', 'public');
        }

        $order = Order::create([
            'order_code'      => $orderCode,
            'nama'            => $request->nama,
            'phone'           => $request->phone,
            'payment_method'  => $request->payment_method,
            'bukti'           => $buktiPath,
            'status'          => 'baru',
        ]);

        // Simpan item pesanan
        if ($request->items) {
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id'  => $order->id,
                    'produk_id' => $item['produk_id'],
                    'varian_id' => $item['varian_id'] ?? null,
                    'qty'       => $item['qty'],
                    'harga'     => $item['harga'],
                ]);
            }
        }

        return redirect()->back()->with('success', 'Pesanan berhasil ditambahkan!');
    }

    // ============================
    // DETAIL PESANAN
    // ============================
    public function show($id)
    {
        $order = Order::with(['details.jasa', 'details.variasi', 'details.bahanIsi', 'details.bahanCover', 'details.warna'])->findOrFail($id);

        return view('admin.detailpesanan', compact('order'));
    }

    // ============================
    // UBAH STATUS PESANAN
    // ============================
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:baru,proses,siap,selesai',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan diperbarui!');
    }

    // ============================
    // HAPUS PESANAN
    // ============================
    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // hapus itemnya
        OrderItem::where('order_id', $order->id)->delete();

        // hapus ordernya
        $order->delete();

        return redirect()->back()->with('success', 'Pesanan berhasil dihapus!');
    }
}
