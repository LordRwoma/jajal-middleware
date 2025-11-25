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
                                <strong>
                                    <a href="{{ asset('storage/' . $order->bukti) }}" target="_blank">
                                        Lihat Bukti
                                    </a>
                                </strong>
                            </div>
                        @endif

                        <hr>

                        <h5 class="fw-bold mt-2 mb-2">Item Pesanan</h5>

                        @php
                            // Gabungkan item produk (OrderItem) + jasa (OrderDetail)
                            $produkItems = $order->items ?? collect();
                            $jasaItems   = $order->details ?? collect();
                            $items       = $produkItems->concat($jasaItems);
                        @endphp

                        @forelse($items as $it)
                            @php
                                // 🔥 Sama persis seperti di invoice:
                                // DETEKSI PRODUK / JASA dari relasi/id
                                $isProduk = !empty($it->produk) || !empty($it->produk_id);
                                $isJasa   = !empty($it->jasa)   || !empty($it->jasa_id);

                                // Nama item
                                $namaItem = $isProduk
                                    ? ($it->produk->nama_produk ?? $it->nama_produk ?? 'Produk')
                                    : ($it->jasa->nama ?? $it->nama_jasa ?? 'Jasa');

                                // Varian / variasi
                                $namaVarian = $it->varian->nama_varian
                                    ?? $it->variasi->nama_variasi
                                    ?? null;

                                // Qty & harga
                                $qty = $it->qty ?? 1;
                                $hargaSatuan = $it->harga_satuan
                                    ?? $it->harga
                                    ?? optional($it->varian)->harga
                                    ?? optional($it->variasi)->harga
                                    ?? 0;

                                $hargaTotal = $it->harga_total ?? ($hargaSatuan * $qty);

                                // Relasi bahan & warna (umumnya di JASA)
                                $bahanIsi   = $it->bahanIsi   ?? null;
                                $bahanCover = $it->bahanCover ?? null;
                                $warna      = $it->warna      ?? null;
                            @endphp

                            <div class="detail-row">
                                <div>
                                    {{-- Label Produk/Jasa --}}
                                    @if($isProduk)
                                        <span class="badge bg-secondary mb-1">Produk</span>
                                    @elseif($isJasa)
                                        <span class="badge bg-info mb-1">Jasa</span>
                                    @endif

                                    <p class="mb-0">{{ $namaItem }}</p>

                                    @if($namaVarian)
                                        <small class="text-muted">Varian: {{ $namaVarian }}</small><br>
                                    @endif

                                    @if($bahanIsi)
                                        <small class="text-muted">
                                            {{ $bahanCover ? 'Bahan Isi' : 'Bahan' }}: {{ $bahanIsi->nama_bahan }}
                                        </small><br>
                                    @endif

                                    @if($bahanCover)
                                        <small class="text-muted">Bahan Cover: {{ $bahanCover->nama_bahan }}</small><br>
                                    @endif

                                    @if($warna)
                                        <small class="text-muted">Warna: {{ $warna->nama_warna }}</small><br>
                                    @endif

                                    <small class="text-muted">
                                        {{ $qty }}x @ Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                    </small>
                                </div>

                                <div class="fw-bold text-primary">
                                    Rp {{ number_format($hargaTotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">Belum ada item pesanan.</p>
                        @endforelse

                        <hr>

                        <p class="total-payment-label">Total Pembayaran</p>
                        <p class="total-payment-value">
                            Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                        </p>

                    </div>
                </div>

            @empty
                <p class="text-center text-muted">Masukkan nomor pesanan untuk melihat status.</p>
            @endforelse

        </div>

    </div>

    <style>
        .status-proses {
            color: orange;
            font-weight: bold;
        }

        .status-selesai {
            color: green;
            font-weight: bold;
        }
    </style>

@endsection
