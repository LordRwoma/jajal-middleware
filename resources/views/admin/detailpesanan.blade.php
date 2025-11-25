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

    {{-- INFORMASI PESANAN --}}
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
                {{-- pakai grand_total biar konsisten --}}
                <p class="mb-1"><strong>Total:</strong> Rp {{ number_format($order->grand_total ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- ITEM PESANAN --}}
    <div class="card p-3">
        <h6 class="mb-3">Item Pesanan</h6>

        @php
            $produkItems = $order->items ?? collect();
            $jasaItems   = $order->details ?? collect();
            $adaItem     = $produkItems->isNotEmpty() || $jasaItems->isNotEmpty();
        @endphp

        @if (! $adaItem)
            <p class="text-muted">Tidak ada item pada pesanan ini.</p>
        @endif

        {{-- ========== PRODUK (OrderItem) ========== --}}
        @foreach($produkItems as $item)
            @php
                $namaProduk = optional($item->produk)->nama_produk ?? 'Produk';
                $namaVarian = optional($item->varian)->nama_varian;

                $qty         = $item->qty ?? 1;
                $hargaSatuan = $item->harga ?? 0;
                $totalItem   = $qty * $hargaSatuan;
            @endphp

            <div class="p-3 mb-2 border rounded">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="badge bg-secondary mb-2">Produk</span>
                        <p class="mb-1"><strong>Nama Produk:</strong> {{ $namaProduk }}</p>

                        @if($namaVarian)
                            <p class="mb-1"><strong>Varian:</strong> {{ $namaVarian }}</p>
                        @endif

                        <p class="mb-1"><strong>Qty:</strong> {{ $qty }}</p>
                        <p class="mb-1"><strong>Harga Satuan:</strong> Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</p>
                        <p class="mb-1"><strong>Total Item:</strong> Rp {{ number_format($totalItem, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- ========== JASA (OrderDetail) ========== --}}
        @foreach($jasaItems as $item)
            @php
                $namaJasa    = optional($item->jasa)->nama ?? 'Jasa';
                $namaVariasi = optional($item->variasi)->nama_variasi;

                $qty         = $item->qty ?? 1;
                $hargaSatuan = $item->harga_satuan ?? 0;
                $totalItem   = $item->harga_total ?? ($qty * $hargaSatuan);

                $bahanIsi    = $item->bahanIsi ?? null;
                $bahanCover  = $item->bahanCover ?? null;
                $warna       = $item->warna ?? null;
            @endphp

            <div class="p-3 mb-2 border rounded">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="badge bg-info mb-2">Jasa</span>
                        <p class="mb-1"><strong>Jasa:</strong> {{ $namaJasa }}</p>

                        @if($namaVariasi)
                            <p class="mb-1"><strong>Variasi:</strong> {{ $namaVariasi }}</p>
                        @endif

                        @if($bahanIsi)
                            <p class="mb-1"><strong>Bahan Isi:</strong> {{ $bahanIsi->nama_bahan }}</p>
                        @endif
                        @if($bahanCover)
                            <p class="mb-1"><strong>Bahan Cover:</strong> {{ $bahanCover->nama_bahan }}</p>
                        @endif
                        @if($warna)
                            <p class="mb-1"><strong>Warna:</strong> {{ $warna->nama_warna }}</p>
                        @endif

                        <p class="mb-1"><strong>Qty:</strong> {{ $qty }}</p>
                        <p class="mb-1"><strong>Harga Satuan:</strong> Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</p>
                        <p class="mb-1"><strong>Total Item:</strong> Rp {{ number_format($totalItem, 0, ',', '.') }}</p>
                    </div>

                    @if($item->file_url)
                        <div class="text-end">
                            <a href="{{ $item->file_url }}" class="btn btn-outline-primary btn-sm" target="_blank">
                                Lihat / Download Dokumen
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if($order->bukti_url)
    <div class="card p-3 mt-3">
        <h6 class="mb-3">Bukti Pembayaran</h6>
        <a href="{{ $order->bukti_url }}" target="_blank" class="btn btn-outline-primary btn-sm">
            Lihat / Download Bukti
        </a>
    </div>
    @endif

</div>
@endsection
