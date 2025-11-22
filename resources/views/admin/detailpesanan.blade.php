@extends('layouts.dashboardadmin')

@section('title', 'Detail Pesanan - ' . ($order->order_code ?? 'ORD-' . $order->id))

@section('content')
<aside class="sidebar">
    <div class="text-center py-4">
        <img src="/img/robot.png" alt="logo" class="sidebar-logo mb-2">
        <h6 class="text-white fw-bold">SI<span class="text-light">Roma</span></h6>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolaproduk') }}"class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolajasa') }}" class="nav-link"><i class="bi bi-gear"></i> Kelola Jasa</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolapesanan') }}" class="nav-link active"><i class="bi bi-bag"></i> Kelola Pesanan</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolakeuangan') }}" class="nav-link"><i class="bi bi-cash-coin"></i> Kelola Keuangan</a></li>
        <li class="nav-item mt-auto"><a href="{{route('dashboard')}}" class="nav-link logout"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
      </ul>
</aside>

<div class="main-content">

    <div class="page-header">
        <div class="title-with-icon">
            <div class="icon-box"><i class="bi bi-receipt"></i></div>
            <h1>Detail Pesanan</h1>
        </div>
        <a href="{{ route('admin.kelolapesanan') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="card p-3 mb-3">
        <h6 class="mb-3">Informasi Pesanan</h6>
        <div class="row">
            <div class="col-md-6">
                <p class="mb-1"><strong>Kode Pesanan:</strong> {{ $order->order_code ?? 'ORD-' . $order->id }}</p>
                <p class="mb-1"><strong>Pelanggan:</strong> {{ $order->nama }}</p>
                <p class="mb-1"><strong>Nomor HP:</strong> {{ $order->phone }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Status:</strong> {{ strtoupper($order->status ?? 'baru') }}</p>
                <p class="mb-1"><strong>Metode Pembayaran:</strong> {{ strtoupper($order->payment_method) }}</p>
                <p class="mb-1"><strong>Total:</strong> Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <h6 class="mb-3">Item Pesanan</h6>

        @forelse($order->details as $item)
            <div class="p-3 mb-2 border rounded">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="mb-1"><strong>Jasa:</strong> {{ optional($item->jasa)->nama ?? '-' }}</p>
                        <p class="mb-1"><strong>Variasi:</strong> {{ optional($item->variasi)->nama_variasi ?? '-' }}</p>
                        @if($item->bahanIsi)
                        <p class="mb-1"><strong>Bahan Isi:</strong> {{ $item->bahanIsi->nama_bahan }}</p>
                        @endif
                        @if($item->bahanCover)
                        <p class="mb-1"><strong>Bahan Cover:</strong> {{ $item->bahanCover->nama_bahan }}</p>
                        @endif
                        @if($item->warna)
                        <p class="mb-1"><strong>Warna:</strong> {{ $item->warna->nama_warna }}</p>
                        @endif
                        <p class="mb-1"><strong>Qty:</strong> {{ $item->qty }}</p>
                        <p class="mb-1"><strong>Harga Satuan:</strong> Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
                        <p class="mb-1"><strong>Total Item:</strong> Rp {{ number_format($item->harga_total, 0, ',', '.') }}</p>
                    </div>
                    @if($item->file_url)
                        <div class="text-end">
                            <a href="{{ $item->file_url }}" class="btn btn-outline-primary btn-sm" target="_blank">Lihat / Download Dokumen</a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted">Tidak ada item pada pesanan ini.</p>
        @endforelse
    </div>

    @if($order->bukti_url)
    <div class="card p-3 mt-3">
        <h6 class="mb-3">Bukti Pembayaran</h6>
        <a href="{{ $order->bukti_url }}" target="_blank" class="btn btn-outline-primary btn-sm">Lihat / Download Bukti</a>
    </div>
    @endif

</div>
@endsection
