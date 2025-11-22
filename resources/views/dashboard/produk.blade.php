@extends('layouts.dashboard')

@section('title', 'Katalog Produk - SiRoma')

@section('content')
<div class="katalog-wrapper">

    <div class="back-section">
        <a href="{{ route('dashboard.katalog') }}" class="btn-back">← Kembali ke Katalog</a>
    </div>

    <section class="kategori-section">
        <h3 class="section-title">Kategori</h3>
        <div class="kategori-scroll">
            @foreach ($kategori as $item)
                <button class="kategori-btn">{{ $item->kategori }}</button>
            @endforeach
        </div>
    </section>
    
    <section class="produk-section produk-section-spaced">
        <h3 class="section-title">Semua Produk</h3>
        <div class="produk-grid center-grid">

            {{-- ================= PRODUK DINAMIS ================= --}}
            @forelse ($produk as $item)
                <div class="produk-card">

                    <div class="produk-img"
                        style="background-image: url('{{ asset('storage/' . $item->gambar) }}')">
                    </div>

                    <div class="produk-info">
                        <h4>{{ $item->nama_produk }}</h4>

                        @if ($item->harga > 0)
                            <p class="produk-price">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>
                        @endif

                        <p class="produk-desc">{{ $item->deskripsi }}</p>
                    </div>

                    <button class="btn-cart"
                        data-bs-toggle="modal"
                        data-bs-target="#modalVarian"
                        onclick="loadVarian({{ $item->id_produk }})">
                        Beli
                    </button>

                </div>
            @empty
                <p>Tidak ada produk tersedia.</p>
            @endforelse
            {{-- =================================================== --}}

        </div>

        <div class="pagination-wrapper d-flex justify-content-center mt-4">
            {{ $produk->links() }}
        </div>
    </section>
</div>

<!-- Modal Pilih Varian -->
<div class="modal fade" id="modalVarian" tabindex="-1" aria-labelledby="modalVarianLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalVarianLabel">Pilih Varian Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- ✅ TAMBAH ID FORM --}}
            <form class="form-produk-keranjang" method="POST" action="{{ route('keranjang.addProduk') }}">
                @csrf

                <div class="modal-body">

                    <input type="hidden" name="produk_id" id="modalProdukID">

                    <div class="mb-3">
                        <label class="form-label">Varian</label>
                        <select class="form-select" id="modalVarianSelect" name="varian_id" required>
                            <option value="">Memuat varian...</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        {{-- ✅ TAMBAH ID QTY --}}
                        <input id="modalQty" type="number" class="form-control" name="qty" min="1" value="1">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Masukkan Keranjang</button>
                </div>

            </form>

        </div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/katalog.css') }}">

{{-- ✅ SweetAlert2 HARUS ADA & DI ATAS katalog.js --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="{{ asset('js/katalog.js') }}" defer></script>
@endsection
