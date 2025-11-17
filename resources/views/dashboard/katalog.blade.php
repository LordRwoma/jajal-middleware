@extends('layouts.dashboard')

@section('title', 'Katalog - SiRoma')

@section('content')
    <div class="page-header">
        <h2 class="page-title">Katalog SiRoma</h2>
        <p class="page-subtitle">Temukan berbagai produk & jasa percetakan terbaik dengan harga bersahabat.</p>
    </div>

    <div class="katalog-wrapper">
        {{-- =================== BAGIAN JASA =================== --}}
        <section class="jasa-section">
            <div class="section-header">
                <h3 class="section-title">Katalog Jasa</h3>
                <a href="{{ route('dashboard.katalog') }}" class="lihat-semua">Lihat Semua</a>
            </div>

            <div class="jasa-grid center-grid">
                @forelse ($jasa as $item)
                    <div class="jasa-card">
                        <div class="jasa-img" style="background-image: url('{{ asset('images/' . $item->gambar) }}');">
                        </div>

                        <div class="jasa-info">
                            <h4>{{ $item->nama }}</h4>

                            @if ($item->harga > 0)
                                <p class="jasa-price">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            @endif

                            <p class="jasa-desc">{{ $item->deskripsi }}</p>
                        </div>

                        <a href="{{ route('dashboard.katalog.jasa.detail', $item->id) }}" class="btn-cart">
                            Beli
                        </a>
                    </div>
                @empty
                    <p>Tidak ada jasa tersedia saat ini.</p>
                @endforelse
            </div>
        </section>

        {{-- =================== BAGIAN PRODUK =================== --}}
        <section class="produk-section produk-section-spaced">
            <div class="section-header">
                <h3 class="section-title">Katalog Produk</h3>
                <a href="{{ route('dashboard.katalog.produk') }}" class="lihat-semua">Lihat Semua</a>
            </div>

            <div class="produk-grid center-grid">
                @forelse($produk as $item)
                    <div class="produk-card">
                        <div class="produk-img" style="background-image: url('{{ asset('images/' . $item->gambar) }}');">
                        </div>

                        <div class="produk-info">
                            <h4>{{ $item->nama }}</h4>

                            @if($item->harga > 0)
                                <p class="produk-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                            @endif

                            <p class="produk-desc">{{ $item->deskripsi }}</p>
                        </div>

                        <a href="{{ route('dashboard.katalog.beli', ['id' => $item->id]) }}" class="btn-cart">Beli</a>
                    </div>
                @empty
                    <p>Tidak ada produk tersedia saat ini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
    <script src="{{ asset('js/katalog.js') }}" defer></script>
@endsection
