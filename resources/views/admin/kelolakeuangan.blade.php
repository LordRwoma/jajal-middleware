@extends('layouts.dashboardadmin')

@section('title', 'Kelola Keuangan - SiRoma')

@section('content')

<aside class="sidebar">
    <div class="text-center py-4">
        <img src="img/robot.png" alt="logo" class="sidebar-logo mb-2">
        <h6 class="text-white fw-bold">SI<span class="text-light">Roma</span></h6>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolaproduk') }}"class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolajasa') }}" class="nav-link"><i class="bi bi-gear"></i> Kelola Jasa</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolapesanan') }}" class="nav-link"><i class="bi bi-bag"></i> Kelola Pesanan</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolakeuangan') }}" class="nav-link active"><i class="bi bi-cash-coin"></i> Kelola Keuangan</a></li>
        <li class="nav-item mt-auto"><a href="{{route('dashboard')}}" class="nav-link logout"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
    </ul>
</aside>

<div class="main-content">

    {{-- SEARCH --}}
    <div class="search-box">
        <input type="text" placeholder="Search........">
        <button>🔍</button>
    </div>

    <h2 class="mb-4"><span class="me-2">💼</span><b>Kelola Keuangan</b></h2>

    {{-- Filter Tanggal --}}
    <div class="content-box">
        <div class="content-title">Filter Tanggal</div>

        <form method="GET">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal Batas</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
            </div>

            <button class="btn btn-primary mt-2 px-4">Terapkan</button>
        </form>
    </div>

    @php
        // 🔥 Hitung ulang pakai grand_total dari setiap order
        $totalPendapatan = $orders->sum(fn($o) => $o->grand_total);
        $totalCash       = $orders->where('payment_method', 'cash')
                                  ->sum(fn($o) => $o->grand_total);
        $totalQris       = $orders->where('payment_method', 'qris')
                                  ->sum(fn($o) => $o->grand_total);
    @endphp

    {{-- STAT BOX --}}
    <div class="d-flex justify-content-between">
        <div class="stat-box">
            <h6>Total Pendapatan</h6>
            <div class="stat-value">Rp {{ number_format($totalPendapatan) }}</div>
            <small>{{ $orders->count() }} transaksi</small>
        </div>

        <div class="stat-box">
            <h6>Pembayaran Cash</h6>
            <div class="stat-value">Rp {{ number_format($totalCash) }}</div>
            <small>{{ $orders->where('payment_method', 'cash')->count() }} transaksi</small>
        </div>

        <div class="stat-box">
            <h6>Pembayaran QRIS</h6>
            <div class="stat-value">Rp {{ number_format($totalQris) }}</div>
            <small>{{ $orders->where('payment_method', 'qris')->count() }} transaksi</small>
        </div>
    </div>

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="content-box mt-4">
        <div class="content-title">Riwayat Transaksi</div>

        @if ($orders->isEmpty())
            <div class="no-transaction">Tidak ada transaksi selesai</div>
        @else
            @foreach ($orders as $o)
                <div class="transaction-item">
                    <div>
                        <b>{{ $o->order_code }}</b><br>
                        {{ $o->nama }} • {{ $o->phone }}<br>
                        <small>{{ $o->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                    <div class="text-end">
                        <b class="text-success">
                            Rp {{ number_format($o->grand_total) }}
                        </b><br>
                        <span class="badge bg-primary">{{ strtoupper($o->payment_method) }}</span>
                    </div>
                </div>
            @endforeach
        @endif

    </div>

</div>

@endsection
