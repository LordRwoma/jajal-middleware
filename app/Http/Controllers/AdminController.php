<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;

class AdminController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->take(5)->get();

        $stats = [
            'baru'      => Order::where('status', 'baru')->count(),
            'proses'    => Order::where('status', 'proses')->count(),
            'total'     => Order::count(),
            'pendapatan'=> Order::where('status', 'selesai')->sum('total'),
        ];

        return view('admin.admindashboard', compact('orders', 'stats'));
    }

    public function login() { return view('admin.adminlogin'); }

    public function kelolaJasa() { return view('admin.kelolajasa'); }

    public function kelolaProduk()
    {
        $produk = Produk::with('varian')->get();
        return view('admin.kelolaproduk', compact('produk'));
    }

    public function kelolaPesanan() { return view('admin.kelolapesanan'); }
    public function kelolaKeuangan() { return view('admin.kelolakeuangan'); }
}
