@extends('layouts.dashboard')

@section('title', 'Checkout - SiRoma')

@section('content')

<div class="checkout-container">

    <div class="checkout-header">
        <a href="{{ route('dashboard.katalog') }}" class="btn-back">&larr; Kembali</a>
        <h2>Checkout</h2>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div style="background:#10b981;color:white;padding:10px;border-radius:8px;margin-bottom:1rem;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:1rem;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('dashboard.checkout.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" id="payment_method_input" name="payment_method" value="cash">
        <div id="client-error-box" class="form-alert form-alert-error" style="display:none;"></div>

        @if ($errors->any())
            <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:1rem;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    <div class="checkout-content scrollable-section">
        <!-- Data Pelanggan -->
        <div class="section-customer">
            <h3>Data Pelanggan</h3>
            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Masukkan nama lengkap" class="input-field" required>
            </div>
            <div class="form-group">
                <label>Nomor HP (WhatsApp) <span class="required">*</span></label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="Masukkan nomor WhatsApp" class="input-field" required>
            </div>
        </div>

        <div class="checkout-content scrollable-section">

            <!-- ========================= -->
            <!-- DATA PELANGGAN -->
            <!-- ========================= -->
            <div class="section-customer">
                <h3>Data Pelanggan</h3>

                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap"
                           class="input-field" required value="{{ old('nama') }}">
                    @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label>Nomor HP (WhatsApp) <span class="required">*</span></label>
                    <input type="text" name="phone" placeholder="Masukkan nomor WhatsApp"
                           class="input-field" required value="{{ old('phone') }}">
                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <!-- ========================= -->
            <!-- PESANAN ANDA -->
            <!-- ========================= -->
            <div class="section-order">
                <h3>Pesanan Anda</h3>

                @if ($keranjang->isEmpty())
                    <div style="padding: 12px 0; color:#64748b;">
                        Keranjang kosong. Silakan pilih layanan terlebih dahulu.
                    </div>
                @else
                    @foreach ($keranjang as $item)
                        <div class="order-item">

                            <div class="item-img"
                                 style="background-image:url('{{ asset('images/' . strtolower(str_replace(' ', '', $item->jasa->nama)) . '.png') }}');">
                            </div>

                            <div class="item-info">
                                <h4>{{ $item->jasa->nama }}</h4>

                                <p>
                                    @if($item->variasi)
                                        {{ $item->variasi->nama_variasi }}
                                    @endif

                                    @if($item->bahan_isi)
                                        | {{ $item->bahan_isi->nama_bahan }}
                                    @endif

                                    @if($item->bahan_cover)
                                        | Cover: {{ $item->bahan_cover->nama_bahan }}
                                    @endif

                                    @if($item->warna)
                                        | Warna: {{ $item->warna->nama_warna }}
                                    @endif
                                </p>

                                <div class="quantity-control">
                                    <span class="qty-value">{{ $item->qty }} x</span>
                                </div>
                            </div>

                            <div class="item-price">
                                Rp {{ number_format($item->harga_total, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- ========================= -->
            <!-- TOTAL -->
            <!-- ========================= -->
            <div class="order-total">
                <h3>TOTAL</h3>
                <p>Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
            </div>

            <!-- ========================= -->
            <!-- METODE PEMBAYARAN -->
            <!-- ========================= -->
            <div class="payment-method">
                <h3>Metode Pembayaran</h3>

                <div class="payment-options">
                    <button type="button" class="payment-btn active" data-method="cash">💵 Cash</button>
                    <button type="button" class="payment-btn" data-method="qris">📱 QRIS</button>
                </div>

                <input type="hidden" name="payment_method" id="payment_method" value="cash">
                @error('payment_method') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- ========================= -->
            <!-- QRIS SECTION -->
            <!-- ========================= -->
            <div id="qris-section" class="qris-section" style="display: none;">
                <div class="qris-container">

                    <div class="qris-box">
                        <img src="{{ asset('images/qris-placeholder.png') }}" alt="QRIS" class="qris-image">
                    </div>

                    <div class="upload-box">
                        <label for="bukti-upload" class="upload-label">
                            <div class="upload-icon">⬆️</div>
                            <p>Klik untuk Upload bukti pembayaran</p>
                        </label>

        <!-- Metode Pembayaran -->
        <div class="payment-method">
            <h3>Metode Pembayaran</h3>
            <div class="payment-options">
                <button type="button" class="payment-btn active" data-method="cash">💵 Cash</button>
                <button type="button" class="payment-btn" data-method="qris">📱 QRIS</button>
            </div>
        </div>

        <!-- Section QRIS (Hidden by default) -->
        <div id="qris-section" class="qris-section" style="display: none;">
            <div class="qris-container">
                <div class="qris-box">
                    <img src="{{ asset('images/qris-placeholder.png') }}" alt="QRIS" class="qris-image">
                </div>
                <div class="upload-box">
                    <label for="bukti-upload" class="upload-label">
                        <div class="upload-icon">📤</div>
                        <p>Upload bukti pembayaran (wajib untuk QRIS)</p>
                    </label>
                    <input type="file" id="bukti-upload" name="payment_proof" class="upload-input" accept="image/*,application/pdf" style="position:absolute;left:-9999px;">
                    @error('payment_proof')
                        <p style="color:#991b1b;font-size:0.9rem;margin-top:8px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- ========================= -->
            <!-- TOMBOL SUBMIT -->
            <!-- ========================= -->
            <button type="submit" class="btn-submit">Buat Pesanan</button>

        </div>
    </form>
</div>

<!-- Floating Chat -->
<button class="floating-chat-btn">💬</button>

@endsection

<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
<script src="{{ asset('js/checkout.js') }}" defer></script>

@if(session('checkout_success'))
<script>
document.addEventListener('DOMContentLoaded', () => {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('checkout_success') }}',
        confirmButtonText: 'OK'
    });
});
</script>
@endif
