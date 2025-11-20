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
                                    @if ($item->tersedia)
                    @endif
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

        <form method="POST" action="{{ route('keranjang.addProduk') }}">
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
                    <input type="number" class="form-control" name="qty" min="1" value="1">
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
    <script src="{{ asset('js/katalog.js') }}" defer></script>


            <script>
            function addToCart(nama, harga) {
                fetch("{{ route('dashboard.keranjang.tambah') }}", {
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


    <script>
    function loadVarian(idProduk) {
        document.getElementById('modalProdukID').value = idProduk;

        let select = document.getElementById('modalVarianSelect');
        select.innerHTML = `<option value="">Memuat...</option>`;

        fetch('/product/varian/' + idProduk)
            .then(res => res.json())
            .then(data => {
                select.innerHTML = "";

                data.forEach(v => {
                    select.innerHTML += `
                        <option value="${v.id_varian}">
                            ${v.nama_varian} - Rp ${Number(v.harga).toLocaleString('id-ID')}
                        </option>`;
                });

                if (data.length === 0) {
                    select.innerHTML = `<option value="">Tidak ada varian</option>`;
                }
            })
            .catch(err => {
                select.innerHTML = `<option value="">Gagal memuat</option>`;
            });
    }
    </script>

    @endsection


    