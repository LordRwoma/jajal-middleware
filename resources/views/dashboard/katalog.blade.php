@extends('layouts.dashboard')

@section('title', 'Katalog - SiRoma')

@section('content')
    <div class="page-header">
        <h2 class="page-title">Katalog SiRoma</h2>
        <p class="page-subtitle">Temukan berbagai produk & ` percetakan terbaik dengan harga bersahabat.</p>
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
                        <div class="jasa-img"
                             style="background-image: url('{{ asset('images/' . $item->gambar) }}')">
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
                <a href="{{ route('dashboard.katalog.produk') }}" class="lihat-semua">Lihat Semua →</a>
            </div>

            <div class="produk-grid center-grid">
                @forelse($produk as $item)
                    @if ($item->tersedia)

                    @endif

                    <div class="produk-card">

                        <div class="produk-img"
                             style="background-image: url('{{ asset('storage/' . $item->gambar) }}');">
                        </div>

                        <div class="produk-info">
                            <h4>{{ $item->nama_produk }}</h4>

                            @if($item->harga > 0)
                                <p class="produk-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                            @endif

                            <p class="produk-desc">{{ $item->deskripsi }}</p>
                        </div>

                        <button type="button" class="btn-cart" data-bs-toggle="modal"
                                data-bs-target="#modalVarian" onclick="loadVarian({{ $item->id_produk }})">
                            Beli
                        </button>

                    </div>

                @empty
                    <p>Tidak ada produk tersedia saat ini.</p>
                @endforelse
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


    {{-- CSS & JS khusus halaman katalog --}}
    <link rel="stylesheet" href="{{ asset('css/katalog.css') }}">

    {{-- ✅ SweetAlert2 (WAJIB untuk popup) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- JS utama kamu tetap --}}
    <script src="{{ asset('js/katalog.js') }}" defer></script>


    {{-- ✅ POPUP CONFIRM + SUCCESS (tidak mengganggu logic lain) --}}
    <script>
        document.addEventListener("submit", function(e) {
            const form = e.target;

            // hanya tangkap form modal produk
            if (!form.classList.contains("form-produk-keranjang")) return;

            e.preventDefault(); // tahan submit dulu

            const varianSelect = form.querySelector("#modalVarianSelect");
            const qtyInput = form.querySelector('input[name="qty"]');

            if (!varianSelect || !varianSelect.value) {
                Swal.fire({
                    title: "Varian belum dipilih",
                    text: "Pilih varian dulu ya sebelum masuk keranjang.",
                    icon: "warning",
                    confirmButtonText: "Oke"
                });
                return;
            }

            if (qtyInput && parseInt(qtyInput.value) < 1) {
                qtyInput.value = 1;
            }

            Swal.fire({
                title: "Tambah ke keranjang?",
                text: "Yakin mau menambahkan produk ini?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Ya, tambah",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Produk ditambahkan ke keranjang.",
                        icon: "success",
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        form.submit(); // submit asli baru jalan
                    });
                }
            });
        }, true);
    </script>


    {{-- SCRIPT LAMA KAMU TETAP --}}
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
            select.innerHTML = `<option value="">Memuat varian...</option>`;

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
