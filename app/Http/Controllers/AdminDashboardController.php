<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Jasa;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ==========================
        //   HITUNG STATUS PESANAN
        // ==========================
        $baru    = Order::where('status', 'baru')->count();
        $proses  = Order::where('status', 'proses')->count();
        $siap    = Order::where('status', 'siap')->count();
        $selesai = Order::where('status', 'selesai')->count();

        $totalOrder = Order::count();

        // ==========================
        //   PENDAPATAN TOTAL
        // ==========================
        $pendapatan = Order::where('status', 'selesai')
            ->with('items')
            ->get()
            ->sum(fn($o) => $o->items->sum(fn($i) => $i->qty * $i->harga));

        // ==========================
        //   PENDAPATAN HARI INI
        // ==========================
        $harian = Order::where('status', 'selesai')
            ->whereDate('created_at', Carbon::today())
            ->with('items')
            ->get()
            ->sum(fn($o) => $o->items->sum(fn($i) => $i->qty * $i->harga));

        $selesaiHariIni = Order::where('status', 'selesai')
            ->whereDate('created_at', Carbon::today())
            ->count();

        // ==========================
        //   PRODUK & JASA
        // ==========================
        // kalau bos punya kolom 'tersedia' di produk:
        $produkTersedia = Produk::where('tersedia', 1)->count();
        $totalProduk    = Produk::count();

        // kalau bos punya kolom 'tersedia' di jasa:
        $jasaAktif = Jasa::where('tersedia', 1)->count();
        $totalJasa = Jasa::count();

        // ==========================
        //   PESANAN TERBARU
        // ==========================
        $orderTerbaru = Order::with('items')
            ->latest()
            ->first();

        return view('admin.admindashboard', compact(
            'baru',
            'proses',
            'siap',
            'selesai',
            'totalOrder',
            'pendapatan',
            'harian',
            'selesaiHariIni',
            'produkTersedia',
            'totalProduk',
            'jasaAktif',
            'totalJasa',
            'orderTerbaru'
        ));
    }
}
