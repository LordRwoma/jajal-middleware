@extends('layouts.dashboard')

@section('title', 'Lacak Pesanan - SiRoma')

@section('content')
<div class="lacak-container">
    
    <h2 class="page-title">Lacak Pesanan</h2>
    <p class="page-description">Pantau status pesanan Anda secara real-time</p>

    {{-- FORM LACAK PESANAN --}}
    <div class="lacak-search">
        <form action="{{ route('lacak.cari') }}" method="POST" class="lacak-input-group">
            @csrf
            <input type="text" class="lacak-input" name="kode"
                   placeholder="Masukkan nomor pesanan (contoh: ORD-2024-001)" required>
            <button class="btn-lacak" type="submit">
                🔍 Lacak
            </button>
        </form>
    </div>

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <p class="text-danger mt-3 text-center">{{ session('error') }}</p>
    @endif

    {{-- DAFTAR PESANAN --}}
    <div class="pesanan-list mt-4">

        @forelse(($orders ?? []) as $order)
        <div class="pesanan-card">

            <div class="pesanan-header">
                <span class="pesanan-id">{{ $order->order_code }}</span>

                <span class="pesanan-status 
                    @if($order->status === 'baru') status-proses 
                    @elseif($order->status === 'proses') status-proses 
                    @elseif($order->status === 'siap') status-proses 
                    @else status-selesai @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="pesanan-detail">

                <div class="detail-row">
                    <span>Tanggal Pesanan</span>
                    <strong>{{ $order->created_at->format('d M Y, H:i') }}</strong>
                </div>

                <div class="detail-row">
                    <span>Nama Pemesan</span>
                    <strong>{{ $order->nama }}</strong>
                </div>

                <div class="detail-row">
                    <span>No. HP</span>
                    <strong>{{ $order->phone }}</strong>
                </div>

                <div class="detail-row">
                    <span>Metode Pembayaran</span>
                    <strong>{{ strtoupper($order->payment_method) }}</strong>
                </div>

                {{-- Jika ada bukti pembayaran --}}
                @if ($order->bukti)
                <div class="detail-row">
                    <span>Bukti Pembayaran</span>
                    <strong><a href="{{ asset('storage/'.$order->bukti) }}" target="_blank">
                        Lihat Bukti
                    </a></strong>
                </div>
                @endif

                <hr>

                <h5 class="fw-bold mt-2 mb-2">Item Pesanan</h5>

                @foreach($order->items as $item)
                <div class="detail-row">

                    <div>
                        {{-- Label Produk/Jasa --}}
                        @if($item->produk)
                            <span class="badge bg-secondary mb-1">Produk</span>
                            <p class="mb-0">{{ $item->produk->nama_produk }}</p>

                            @if ($item->varian)
                                <small class="text-muted">
                                    Varian: {{ $item->varian->nama_varian }}
                                </small><br>
                            @endif

                        @elseif($item->jasa)
                            <span class="badge bg-info mb-1">Jasa</span>
                            <p class="mb-0">{{ $item->jasa->nama }}</p>

                            @if ($item->variasi)
                                <small class="text-muted">Variasi: {{ $item->variasi->nama_variasi }}</small><br>
                            @endif

                            @if($item->warna)
                                <small class="text-muted">Warna: {{ $item->warna->nama_warna }}</small><br>
                            @endif

                            @if($item->bahanIsi)
                                <small class="text-muted">Isi: {{ $item->bahanIsi->nama_bahan }}</small><br>
                            @endif

                            @if($item->bahanCover)
                                <small class="text-muted">Cover: {{ $item->bahanCover->nama_bahan }}</small><br>
                            @endif
                        @endif

                        <small class="text-muted">
                            {{ $item->qty }}x @ Rp {{ number_format($item->harga) }}
                        </small>
                    </div>

                    <div class="fw-bold text-primary">
                        Rp {{ number_format($item->qty * $item->harga) }}
                    </div>

                </div>
                @endforeach

                <hr>

                <p class="total-payment-label">Total Pembayaran</p>
                <p class="total-payment-value">
                    Rp {{ number_format($order->items->sum(fn($i) => $i->harga * $i->qty)) }}
                </p>

            </div>
        </div>

        @empty
            <p class="text-center text-muted">Masukkan nomor pesanan untuk melihat status.</p>
        @endforelse

    </div>

</div>

<style>
    .status-proses { color: orange; font-weight: bold; }
    .status-selesai { color: green; font-weight: bold; }
</style>

@endsection
