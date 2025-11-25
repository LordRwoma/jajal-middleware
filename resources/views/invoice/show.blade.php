@extends('layouts.dashboard')

@section('title', 'Invoice - SiRoma')

@section('content')
    @php
        // Produk & jasa dipisah
        $produkItems = $order->items ?? collect();   // OrderItem (produk)
        $jasaItems   = $order->details ?? collect(); // OrderDetail (jasa/print)

        // Total pakai accessor grand_total
        $subtotal = $order->grand_total;
    @endphp

    <div class="invoice-wrap">

        {{-- STATUS BAR --}}
        <div class="invoice-status">
            <div class="status-icon">✓</div>
        </div>

        <div class="invoice-card">

            {{-- HEADER TOKO --}}
            <div class="invoice-header">
                <div class="logo-box"></div>
                <div class="store">
                    <h3>Fotocopy & Percetakan Roma</h3>
                    <p>Jl. Letjend Sutoyo No.4 No.21, Burengan, Kec. Pesantren, Kabupaten Kediri, Jawa Timur 64131</p>
                </div>
            </div>

            <div class="divider"></div>

            {{-- INFO PESANAN --}}
            <div class="invoice-info">
                <div class="info-left">
                    <div class="row">
                        <span class="label">Nomor Pesanan</span>
                        <span class="value">{{ $order->order_code ?? ('ORD-' . $order->id) }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Nama Pelanggan</span>
                        <span class="value">{{ $order->nama }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Metode Pembayaran</span>
                        <span class="value">{{ strtoupper($order->payment_method ?? 'cash') }}</span>
                    </div>
                </div>

                <div class="info-right">
                    <div class="row">
                        <span class="label">Tanggal</span>
                        <span class="value">
                            {{ optional($order->created_at)->format('d/m/Y') ?? date('d/m/Y') }}
                        </span>
                    </div>
                    <div class="row">
                        <span class="label">Nomor HP</span>
                        <span class="value">{{ $order->phone }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Status</span>
                        @php
                            $statusText = $order->status ?? 'Pesanan Baru';
                        @endphp
                        <span class="badge-status">{{ $statusText }}</span>
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            {{-- DETAIL PESANAN --}}
            <div class="invoice-detail">
                <h4>Detail Pesanan</h4>

                @php $adaItem = false; @endphp

                {{-- =============== PRODUK (OrderItem) =============== --}}
                @foreach($produkItems as $it)
                    @php
                        $adaItem   = true;
                        $namaItem  = $it->produk->nama_produk ?? $it->nama_produk ?? 'Produk';
                        $namaVarian = $it->varian->nama_varian ?? null;

                        $qty = $it->qty ?? 1;
                        $hargaSatuan = $it->harga_satuan
                            ?? $it->harga
                            ?? optional($it->varian)->harga
                            ?? 0;

                        $hargaTotal = $it->harga_total ?? ($hargaSatuan * $qty);
                    @endphp

                    <div class="detail-item">
                        <div class="detail-left">
                            <div class="item-name">{{ $namaItem }}</div>

                            @if($namaVarian)
                                <div class="item-sub">Varian: {{ $namaVarian }}</div>
                            @endif

                            <div class="item-sub">
                                {{ $qty }}x @ Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="detail-right">
                            Rp {{ number_format($hargaTotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                {{-- =============== JASA (OrderDetail) =============== --}}
                @foreach($jasaItems as $it)
                    @php
                        $adaItem   = true;
                        $namaItem   = $it->jasa->nama ?? $it->nama_jasa ?? 'Jasa';
                        $namaVarian = $it->variasi->nama_variasi ?? null;

                        $qty = $it->qty ?? 1;
                        $hargaSatuan = $it->harga_satuan
                            ?? $it->harga
                            ?? optional($it->variasi)->harga
                            ?? 0;

                        $hargaTotal = $it->harga_total ?? ($hargaSatuan * $qty);

                        $bahanIsi   = $it->bahanIsi   ?? null;
                        $bahanCover = $it->bahanCover ?? null;
                        $warna      = $it->warna      ?? null;
                    @endphp

                    <div class="detail-item">
                        <div class="detail-left">
                            <div class="item-name">{{ $namaItem }}</div>

                            @if($namaVarian)
                                <div class="item-sub">Variasi: {{ $namaVarian }}</div>
                            @endif

                            {{-- Info tambahan khusus jasa --}}
                            @if($bahanIsi)
                                <div class="item-sub">
                                    {{ $bahanCover ? 'Bahan Isi' : 'Bahan' }}:
                                    {{ $bahanIsi->nama_bahan }}
                                </div>
                            @endif

                            @if($bahanCover)
                                <div class="item-sub">
                                    Bahan Cover: {{ $bahanCover->nama_bahan }}
                                </div>
                            @endif

                            @if($warna)
                                <div class="item-sub">
                                    Warna: {{ $warna->nama_warna }}
                                </div>
                            @endif

                            @if(!empty($it->file_url))
                                <div class="item-sub">
                                    File: <a href="{{ $it->file_url }}" target="_blank">Lihat File</a>
                                </div>
                            @endif

                            <div class="item-sub">
                                {{ $qty }}x @ Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="detail-right">
                            Rp {{ number_format($hargaTotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                @unless($adaItem)
                    <p class="empty-text">Belum ada item pesanan.</p>
                @endunless
            </div>

            <div class="divider"></div>

            {{-- TOTAL --}}
            <div class="invoice-total">
                <div class="total-row">
                    <span>Total Pembayaran</span>
                    <span class="total-amount">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="total-note">
                    <div class="note-title">Total Pembayaran</div>
                    <div class="note-text">
                        Pesanan akan diproses dan anda akan dihubungi via WhatsApp untuk informasi lebih lanjut.
                        Pembayaran dilakukan saat pengambilan.
                    </div>
                </div>
            </div>

            {{-- BUKTI PEMBAYARAN --}}
            @if ($order->bukti)
                <div class="divider"></div>
                <div class="bukti-wrap">
                    <p class="label">Bukti Pembayaran</p>
                    <img class="bukti-img" src="{{ asset('storage/' . $order->bukti) }}" alt="Bukti Pembayaran">
                </div>
            @endif

            {{-- AKSI --}}
            <div class="invoice-actions">
                <a href="{{ route('invoice.download', $order->id) }}" class="btn-outline">
                    Cetak Invoice
                </a>

                @php
                    $waText = "Halo admin SiRoma, saya sudah checkout pesanan "
                        . ($order->order_code ?? ('ORD-' . $order->id))
                        . " dengan total Rp " . number_format($subtotal,0,',','.') . ".";
                    $waLink = "https://wa.me/62" . ltrim($order->phone, '0') . "?text=" . urlencode($waText);
                @endphp

                <a href="{{ $waLink }}" target="_blank" class="btn-primary">
                    Kirim Ke WhatsApp
                </a>
            </div>

        </div>
    </div>

    <link rel="stylesheet" href="{{ asset('css/invoice.css') }}">
@endsection
