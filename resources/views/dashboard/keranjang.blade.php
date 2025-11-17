@extends('layouts.dashboard')

@section('title', 'Keranjang')

@section('content')

<div class="keranjang-container">

    <h2 class="judul">Keranjang Belanja</h2>

    @if (session('success'))
        <div class="keranjang-alert keranjang-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="keranjang-alert keranjang-alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="keranjang-content {{ $keranjang->count() == 0 ? 'empty-mode' : '' }}">

        <div class="keranjang-items {{ $keranjang->count() == 0 ? 'empty-state' : '' }}">

            @if ($keranjang->count() == 0)

                <div class="keranjang-empty">
                    <h3>Keranjang Belanja Kosong</h3>
                    <p>Yuk mulai pilih layanan atau produk favoritmu!</p>

                    <a href="{{ route('dashboard.katalog') }}" class="btn-belanja">
                        Mulai Belanja
                    </a>
                </div>

            @else

                @foreach ($keranjang as $item)
                    <div class="keranjang-item" data-id="{{ $item->id }}">

                        <div class="item-image"
                            style="background-image: url('{{ asset('images/' . strtolower(str_replace(' ', '', $item->jasa->nama)) . '.png') }}');">
                        </div>

                        <div class="item-details">

                            <p class="item-name">{{ $item->jasa->nama }}</p>

                            <div class="item-spec">

                                @if($item->variasi)
                                    <p>Ukuran/Paket: <b>{{ $item->variasi->nama_variasi }}</b></p>
                                @endif

                                @if ($item->bahan_isi && $item->bahan_cover)
                                    <p>Bahan Isi: <b>{{ $item->bahan_isi->nama_bahan }}</b></p>
                                    <p>Bahan Cover: <b>{{ $item->bahan_cover->nama_bahan }}</b></p>
                                @elseif ($item->bahan_isi)
                                    <p>Bahan: <b>{{ $item->bahan_isi->nama_bahan }}</b></p>
                                @endif

                                @if($item->warna)
                                    <p>Warna: <b>{{ $item->warna->nama_warna }}</b></p>
                                @endif

                                @if($item->page_count)
                                    <p>Halaman Dokumen: <b>{{ $item->page_count }}</b></p>
                                @endif

                                {{-- FILE DOWNLOAD --}}
                                @if ($item->file_url)
                                    <p style="margin-top:6px;">
                                        <a href="{{ $item->file_url }}" target="_blank" class="btn-download-file">
                                            📄 Lihat / Download File
                                        </a>
                                    </p>
                                @endif

                            </div>

                            <p class="item-price" data-price="{{ $item->harga_satuan }}">
                                Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </p>

                        </div>

                        <div class="item-actions">

                            <div class="quantity-control">
                                <button class="qty-btn btn-minus">-</button>
                                <span class="qty-value">{{ $item->qty }}</span>
                                <button class="qty-btn btn-plus">+</button>
                            </div>

                            <button class="btn-remove" data-id="{{ $item->id }}">
                                Hapus
                            </button>

                        </div>

                    </div>
                @endforeach

            @endif

        </div>

        @if ($keranjang->count() != 0)
            <div class="keranjang-summary">

                <h3 class="summary-title">Ringkasan Belanja</h3>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">Rp 0</span>
                </div>

                <div class="summary-row">
                    <span>Ongkir</span>
                    <span>Rp 0</span>
                </div>

            <div class="summary-divider"></div>

            <div class="summary-row total">
                <span>Total</span>
                <span id="total">Rp 0</span>
            </div>

            <a href="{{ route('dashboard.checkout') }}" class="btn-checkout">
                Lanjut Pembayaran
            </a>
        </div>
        @endif

    </div>
</div>

<style>
.btn-download-file {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2563eb;
    padding: 4px 0;
    text-decoration: underline;
}
.btn-download-file:hover {
    color: #1d4ed8;
}
</style>

<link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
<script src="{{ asset('js/keranjang.js') }}" defer></script>

@endsection
