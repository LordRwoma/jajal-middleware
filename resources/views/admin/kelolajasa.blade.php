@extends('layouts.dashboardadmin')

@section('title', 'Kelola Jasa - SiRoma')

@section('content')

{{-- ===================== SIDEBAR ===================== --}}
<aside class="sidebar">
    <div class="text-center py-4">
        <img src="{{ asset('img/robot.png') }}" alt="logo" class="sidebar-logo mb-2">
        <h6 class="text-white fw-bold">SI<span class="text-light">Roma</span></h6>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolaproduk') }}" class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolajasa') }}" class="nav-link active"><i class="bi bi-gear"></i> Kelola Jasa</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolapesanan') }}" class="nav-link"><i class="bi bi-bag"></i> Kelola Pesanan</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolakeuangan') }}" class="nav-link"><i class="bi bi-cash-coin"></i> Kelola Keuangan</a></li>
        <li class="nav-item mt-auto"><a href="{{ route('dashboard') }}" class="nav-link logout"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
    </ul>
</aside>


{{-- ===================== MAIN CONTENT ===================== --}}
<main class="main-content">

    {{-- Search bar --}}
    <div class="search-section">
        <div class="search-box">
            <input type="text" placeholder="Search jasa...">
            <button type="submit">🔍</button>
        </div>
    </div>

    <div class="product-header">
        <h1 class="title">🛠️ <b>Kelola Jasa</b></h1>
    </div>


    {{-- ===================== LIST JASA ===================== --}}
    @forelse($jasa as $j)
    <div class="service-card d-flex align-items-start mt-4">

        {{-- GAMBAR --}}
        <div class="image-placeholder"
            style="background-image: url('{{ asset('storage/'.$j->gambar) }}');">
        </div>

        <div class="service-info">

            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold">{{ $j->nama }}</h5>

                {{-- SWITCH TERSEDIA --}}
                <form action="{{ route('admin.jasa.toggle', $j->id) }}" method="POST">
                    @csrf
                    <label class="switch">
                        <input type="checkbox" onchange="this.form.submit()" {{ $j->tersedia ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </form>
            </div>

            <p class="text-muted">{{ $j->deskripsi }}</p>

            {{-- VARIASI --}}
            <div class="row">
                <div class="col-md-6">
                    <strong>Variasi / Paket</strong>
                    @foreach ($j->variasi as $v)
                        <p class="mb-1">
                            {{ $v->nama_variasi }} — 
                            <span class="text-success">Rp {{ number_format($v->harga) }}</span>
                        </p>
                    @endforeach
                </div>

                <div class="col-md-6">
                    <strong>Bahan (Opsional)</strong>
                    @foreach ($j->bahan as $b)
                        <p class="mb-1">
                            {{ $b->nama_bahan }} — 
                            <span class="text-success">Rp {{ number_format($b->harga) }}</span>
                        </p>
                    @endforeach
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-outline-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEditJasa{{ $j->id }}">
                    ✏ Edit Jasa
                </button>
            </div>

        </div>
    </div>


    {{-- ===================== MODAL EDIT JASA ===================== --}}
    <div class="modal fade" id="modalEditJasa{{ $j->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-3 rounded-4">

                <h5 class="modal-title fw-bold text-center mb-3">Edit Jasa</h5>

                <form action="{{ route('admin.jasa.update', $j->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label>Nama Jasa</label>
                        <input type="text" class="form-control" name="nama" value="{{ $j->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" required>{{ $j->deskripsi }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label>Kategori</label>
                            <input type="text" class="form-control" name="kategori" value="{{ $j->kategori }}">
                        </div>

                        <div class="col-md-6">
                            <label>Upload Gambar (opsional)</label>
                            <input type="file" class="form-control" name="gambar">
                        </div>
                    </div>

                    <label class="fw-bold">Variasi Jasa</label>

                    <div id="variasi-container-{{ $j->id }}">
                        @foreach($j->variasi as $v)
                        <div class="d-flex gap-2 mb-2">
                            <input type="text" name="variasi_nama[]" class="form-control" value="{{ $v->nama_variasi }}">
                            <input type="number" name="variasi_harga[]" class="form-control" value="{{ $v->harga }}">
                        </div>
                        @endforeach
                    </div>

                    <button type="button"
                            class="btn btn-outline-primary btn-sm mb-3"
                            onclick="addVariasi({{ $j->id }})">
                        + Tambah Variasi
                    </button>

                    <div class="text-end">
                        <button class="btn btn-primary">Simpan Perubahan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    @empty
    <p class="text-muted text-center mt-4">Belum ada jasa tersedia.</p>
    @endforelse

</main>


{{-- ===================== SCRIPT DINAMIS ===================== --}}
<script>
function addVariasi(id) {
    const container = document.getElementById(`variasi-container-${id}`);

    container.insertAdjacentHTML('beforeend', `
        <div class="d-flex gap-2 mb-2">
            <input type="text" name="variasi_nama[]" class="form-control" placeholder="Nama variasi">
            <input type="number" name="variasi_harga[]" class="form-control" placeholder="0">
        </div>
    `);
}
</script>

@endsection
