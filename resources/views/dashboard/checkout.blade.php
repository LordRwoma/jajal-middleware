@extends('layouts.dashboard')

@section('title', 'Checkout - SiRoma')

@section('content')

<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('dashboard.katalog') }}" class="btn btn-outline-secondary me-3">
            ← Kembali
        </a>
        <h2 class="m-0">Checkout</h2>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- FORM CHECKOUT --}}
    <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row">

            {{-- FORM KIRI --}}
            <div class="col-lg-7 mb-4">

                {{-- DATA PELANGGAN --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h4 class="mb-3">Data Pelanggan</h4>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP (WhatsApp) <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>


                {{-- PESANAN --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-3">Pesanan Anda</h4>

                        @foreach ($keranjang as $item)
                            <div class="d-flex align-items-center border rounded p-2 mb-2">

                                {{-- Gambar --}}
                                <div style="width:70px; height:70px; background-size:cover;
                                    background-image:url('{{ asset('storage/' . ($item->produk ? $item->produk->gambar : "default.png")) }}');"
                                    class="rounded me-3">
                                </div>

                                {{-- Info --}}
                                <div class="flex-grow-1">
                                    <h6 class="m-0">
                                        {{ $item->produk->nama_produk ?? $item->jasa->nama ?? 'Tanpa Nama' }}
                                    </h6>

                                    <small class="text-muted">
                                        {{-- Untuk produk --}}
                                        @if($item->varian_id)
                                            {{ $item->varian->nama_varian }}
                                        @endif

                                        {{-- Untuk jasa: variasi, warna, bahan --}}
                                        @if($item->variasi) • {{ $item->variasi->nama }} @endif
                                        @if($item->warna) • {{ $item->warna->nama }} @endif
                                        @if($item->bahan_isi) • Isi: {{ $item->bahan_isi->nama }} @endif
                                        @if($item->bahan_cover) • Cover: {{ $item->bahan_cover->nama }} @endif

                                        | {{ $item->qty }}x
                                    </small>

                                </div>

                                {{-- Harga --}}
                                <div class="fw-bold">
                                    Rp {{ number_format($item->harga_total, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

            </div>

            {{-- FORM KANAN --}}
            <div class="col-lg-5">

                {{-- TOTAL --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h4 class="mb-3">Ringkasan Belanja</h4>
                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>

                {{-- PEMBAYARAN --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-body">

                        <h4 class="mb-3">Metode Pembayaran</h4>

                        <div class="btn-group w-100 mb-3">
                            <button type="button" class="btn btn-outline-primary active payment-btn"
                                data-method="cash">💵 Cash</button>

                            <button type="button" class="btn btn-outline-primary payment-btn"
                                data-method="qris">📱 QRIS</button>
                        </div>

                        <input type="hidden" name="payment_method" id="payment_method" value="cash">
                        @error('payment_method') <small class="text-danger">{{ $message }}</small> @enderror

                        {{-- QRIS INPUT --}}
                        <div id="qris-section" class="mt-3" style="display:none;">
                            <label class="form-label">Upload Bukti Pembayaran (QRIS)</label>
                            <input type="file" name="bukti" class="form-control" accept="image/*">
                            @error('bukti') <small class="text-danger">{{ $message }}</small> @enderror

                            <img src="{{ asset('images/qris-placeholder.png') }}" class="img-fluid mt-3 rounded shadow-sm">
                        </div>

                    </div>
                </div>

                {{-- SUBMIT --}}
                <button type="submit" class="btn btn-primary w-100 py-2">
                    Buat Pesanan
                </button>

            </div>
        </div>

    </form>

</div>


{{-- SCRIPT METODE PEMBAYARAN --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const btns = document.querySelectorAll(".payment-btn");
    const input = document.getElementById("payment_method");
    const qris = document.getElementById("qris-section");

    btns.forEach(b => {
        b.addEventListener("click", function() {
            btns.forEach(x => x.classList.remove("active"));
            this.classList.add("active");

            let method = this.dataset.method;
            input.value = method;

            qris.style.display = method === "qris" ? "block" : "none";
        });
    });
});
</script>

@endsection
