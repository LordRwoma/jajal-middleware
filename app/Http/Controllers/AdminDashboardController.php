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
        $proses  = Order::whereIn('status', ['proses', 'siap'])->count();
        $siap    = Order::where('status', 'siap')->count();
        $selesai = Order::where('status', 'selesai')->count();

        $totalOrder = Order::count();

        // ==========================
        //   PENDAPATAN TOTAL
        //   (pakai accessor grand_total)
        // ==========================
        $ordersSelesai = Order::where('status', 'selesai')
            ->with(['items', 'details'])
            ->get();

        $pendapatan = $ordersSelesai->sum(fn ($o) => $o->grand_total);

        // ==========================
        //   PENDAPATAN HARI INI
        // ==========================
        $ordersSelesaiHariIni = Order::where('status', 'selesai')
            ->whereDate('created_at', Carbon::today())
            ->with(['items', 'details'])
            ->get();

        $harian         = $ordersSelesaiHariIni->sum(fn ($o) => $o->grand_total);
        $selesaiHariIni = $ordersSelesaiHariIni->count();

        // ==========================
        //   PRODUK & JASA
        // ==========================
        $produkTersedia = Produk::where('tersedia', 1)->count();
        $totalProduk    = Produk::count();

        $jasaAktif = Jasa::where('tersedia', 1)->count();
        $totalJasa = Jasa::count();

        // ==========================
        //   PESANAN TERBARU
        // ==========================
        $orderTerbaru = Order::with(['items', 'details'])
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
