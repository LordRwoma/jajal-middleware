<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // halaman dashboard utama (bisa diisi statistik, dsb nanti)
        return view('dashboard.index');
    }
}
