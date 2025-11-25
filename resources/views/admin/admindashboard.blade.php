@extends('layouts.dashboardadmin')

@section('title', 'Admin Dashboard - SiRoma')

@section('content')
<aside class="sidebar">
    <div class="text-center py-4">
        <img src="img/robot.png" alt="logo" class="sidebar-logo mb-2">
        <h6 class="text-white fw-bold">SI<span class="text-light">Roma</span></h6>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link active"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolaproduk') }}" class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolajasa') }}" class="nav-link"><i class="bi bi-gear"></i> Kelola Jasa</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolapesanan') }}" class="nav-link"><i class="bi bi-bag"></i> Kelola Pesanan</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolakeuangan') }}" class="nav-link"><i class="bi bi-cash-coin"></i> Kelola Keuangan</a></li>
        <li class="nav-item mt-auto"><a href="{{ route('dashboard') }}" class="nav-link logout"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
    </ul>
</aside>

<main class="content flex-grow-1 p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">
            <i class="bi bi-house-door-fill text-primary me-2"></i>
            Dashboard Admin
        </h3>
    </div>

    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-summary">
                <h6>Pesanan Baru</h6>
                <h4>{{ $baru }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-summary">
                <h6>Dalam Proses</h6>
                <h4>{{ $proses }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-summary">
                <h6>Total Pesanan</h6>
                <h4>{{ $totalOrder }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-summary">
                <h6>Pendapatan Total</h6>
                <h4>Rp {{ number_format($pendapatan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    {{-- PENDAPATAN & INVENTORY --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Pendapatan Hari Ini</h6>
                <p class="text-success fw-bold mb-1">
                    Rp {{ number_format($harian, 0, ',', '.') }}
                </p>
                <small class="text-muted">Dari {{ $selesaiHariIni }} pesanan selesai hari ini</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h6><b>Inventory</b></h6>
                <p class="mb-1">
                    Produk Tersedia
                    <span class="badge bg-success">
                        {{ $produkTersedia }} / {{ $totalProduk }}
                    </span>
                </p>
                <p>
                    Jasa Aktif 
                    <span class="badge bg-success">
                        {{ $jasaAktif }} / {{ $totalJasa }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    {{-- PESANAN TERBARU --}}
    <div class="card p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">Pesanan Terbaru</h6>
            <a href="{{ route('admin.kelolapesanan') }}" class="btn btn-outline-primary btn-sm rounded-pill">Lihat Semua</a>
        </div>

        @if($orderTerbaru)
            @php
                $jumlahItemTerbaru = ($orderTerbaru->items?->count() ?? 0)
                                   + ($orderTerbaru->details?->count() ?? 0);
            @endphp

            <div class="p-3 rounded bg-light border">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $orderTerbaru->order_code }}</strong>
                        <p class="text-muted mb-0">
                            {{ $orderTerbaru->nama }} · {{ $jumlahItemTerbaru }} item
                        </p>
                    </div>
                    <div class="text-end">
                        <span class="text-primary fw-bold">
                            {{-- pakai grand_total biar konsisten --}}
                            Rp {{ number_format($orderTerbaru->grand_total, 0, ',', '.') }}
                        </span><br>
                        <span class="badge bg-warning text-dark">
                            {{ ucfirst($orderTerbaru->status) }}
                        </span>
                    </div>
                </div>
            </div>
        @else
            <p class="text-muted">Belum ada pesanan.</p>
        @endif
    </div>

</main>
@endsection
