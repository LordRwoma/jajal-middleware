@extends('layouts.dashboard')

@section('title', 'Katalog - SiRoma')

@section('content')
    <div class="page-header">
        <h2 class="page-title">Katalog SiRoma</h2>
        <p class="page-subtitle">Temukan berbagai produk & jasa percetakan terbaik dengan harga bersahabat.</p>
    </div>

    <div class="katalog-wrapper">

        {{-- =================== BAGIAN JASA =================== --}}
        <section class="produk-section jasa-section">
            <div class="section-header">
                <h3 class="section-title">Katalog Jasa</h3>
            </div>

            <div class="jasa-grid center-grid">
                @forelse ($jasa as $item)
                    <div class="jasa-card">

                        {{-- GAMBAR JASA DINAMIS --}}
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

                        {{-- Tombol beli ke detail/checkout jasa --}}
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

                {{-- "Lihat Semua" diarahkan ke dashboard.produk --}}
                <a href="{{ route('dashboard.produk') }}" class="lihat-semua">
                    Lihat Semua →
                </a>
            </div>

            <div class="produk-grid center-grid">
                @forelse ($produk as $item)
                    <div class="produk-card">

                        {{-- GAMBAR PRODUK DINAMIS --}}
                        <div class="produk-img" style="background-image: url('{{ asset('images/' . $item->gambar) }}');">
                        </div>

                        <div class="produk-info">
                            <h4>{{ $item->nama }}</h4>

                            {{-- Hanya tampilkan harga jika tidak 0 --}}
                            @if ($item->harga > 0)
                                <p class="produk-price">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            @endif

                            <p class="produk-desc">{{ $item->deskripsi }}</p>
                        </div>

                        {{-- Tombol Beli ke route beli produk --}}
                        <a href="{{ route('dashboard.katalog.beli', ['id' => $item->id]) }}" class="btn-cart">
                            Beli
                        </a>
                    </div>
                @empty
                    <p>Tidak ada produk tersedia saat ini.</p>
                @endforelse
            </div>
        </section>

    </div>

    {{-- CSS & JS khusus halaman katalog (opsional, sesuaikan dengan layout-mu) --}}
    <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">
    <script src="{{ asset('js/katalog.js') }}" defer></script>

    <script>
        function addToCart(nama, harga) {
            fetch("{{ route('keranjang.add') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    nama: nama,
                    harga: harga
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                        window.location.href = "{{ route('dashboard.keranjang') }}";
                    } else {
                        alert('❌ Gagal menambahkan ke keranjang');
                    }
                })
                .catch(err => console.error(err));
        }
    </script>
@endsection