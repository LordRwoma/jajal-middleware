<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        // ============ FILTER TANGGAL ============
        $start = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : null;
        $end   = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : null;

        // Order selesai saja
        $query = Order::with('items')->where('status', 'selesai');

        if ($start && $end) {
            $query->whereBetween('created_at', [$start, $end]);
        }

        $orders = $query->latest()->get();

        // ============ TOTAL PENDAPATAN ============
        $totalPendapatan = $orders->sum(fn($o) =>
            $o->items->sum(fn($i) => $i->qty * $i->harga)
        );

        // ============ PEMBAYARAN CASH ============
        $cashOrders = $orders->where('payment_method', 'cash');
        $totalCash = $cashOrders->sum(fn($o) =>
            $o->items->sum(fn($i) => $i->qty * $i->harga)
        );

        // ============ PEMBAYARAN QRIS ============
        $qrisOrders = $orders->where('payment_method', 'qris');
        $totalQris = $qrisOrders->sum(fn($o) =>
            $o->items->sum(fn($i) => $i->qty * $i->harga)
        );

        return view('admin.kelolakeuangan', [
            'orders' => $orders,
            'totalPendapatan' => $totalPendapatan,
            'totalCash' => $totalCash,
            'totalQris' => $totalQris,
        ]);
    }
}
