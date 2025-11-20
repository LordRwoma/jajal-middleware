@extends('layouts.dashboardadmin')

@section('title', 'Kelola Produk - SiRoma')

@section('content')
<aside class="sidebar">
    <div class="text-center py-4">
        <img src="img/robot.png" alt="logo" class="sidebar-logo mb-2">
        <h6 class="text-white fw-bold">SI<span class="text-light">Roma</span></h6>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link active"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolaproduk') }}" class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolajasa') }}" class="nav-link"><i class="bi bi-gear"></i> Kelola Jasa</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolapesanan') }}" class="nav-link"><i class="bi bi-bag"></i> Kelola Pesanan</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolakeuangan') }}" class="nav-link"><i class="bi bi-cash-coin"></i> Kelola Keuangan</a></li>
        <li class="nav-item mt-auto"><a href="{{route('dashboard')}}" class="nav-link logout"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
      </ul>
    </ul>
</aside>

<main class="main-content">

{{-- SEARCH --}}
<div class="search-section">
    <div class="search-box">
        <input type="text" placeholder="Search........">
        <button type="submit">🔍</button>
    </div>
</div>

{{-- HEADER --}}
<div class="product-header">
    <h1 class="title">📦 <b>Kelola Produk</b></h1>
    <button class="add-product-btn" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
        + Tambah Produk
    </button>

</div>


{{-- ========================= --}}
{{--       MODAL TAMBAH        --}}
{{-- ========================= --}}
<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-labelledby="modalTambahProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-3 rounded-4">

            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold mx-auto">Tambah Produk Baru</h5>
            </div>

            <div class="modal-body">
                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Nama Produk --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control rounded-3" placeholder="Contoh: Pena Gel" required>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control rounded-3" placeholder="Deskripsi Produk....."></textarea>
                    </div>

                    {{-- Kategori & Upload --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control rounded-3" placeholder="Alat Tulis">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Gambar</label>
                            <input type="file" name="gambar" class="form-control rounded-3">
                        </div>
                    </div>

                    {{-- Switch Tersedia --}}
                    <div class="form-check form-switch mb-4">

                        <!-- hidden agar checkbox OFF tetap terkirim -->
                        <input type="hidden" name="tersedia" value="0">

                        <!-- checkbox ON = 1 -->
                        <input class="form-check-input" name="tersedia" type="checkbox" id="tersediaSwitch" value="1" checked>

                        <label class="form-check-label" for="tersediaSwitch">Tersedia</label>
                    </div>


                    {{-- Varian --}}
                    <div class="mb-3">
                        <label class="form-label">Varian Produk</label>

                        <div id="varian-area">
                            <div class="d-flex gap-2 mb-2 varian-item">
                                <input type="text" name="varian_nama[]" class="form-control rounded-3" placeholder="Standard" required>
                                <input type="number" name="varian_harga[]" class="form-control rounded-3" placeholder="0" required>
                            </div>
                        </div>

                        <button type="button" id="btnAddVarian" class="btn btn-outline-primary btn-sm rounded-pill">
                            + Tambah Varian
                        </button>
                    </div>

                    <div class="modal-footer border-0 justify-content-end px-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill">Tambah</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

{{-- ========================= --}}
{{--       MODAL EDIT          --}}
{{-- ========================= --}}
<div class="modal fade" id="modalEditProduk" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content p-3 rounded-4">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold mx-auto">Edit Produk</h5>
      </div>

      <div class="modal-body">
        <form id="formEditProduk" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" id="edit_id" name="id">

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" id="edit_nama" name="nama_produk" class="form-control">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" class="form-control"></textarea>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label>Kategori</label>
                    <input type="text" id="edit_kategori" name="kategori" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Gambar (opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                </div>
            </div>

            <div class="form-check form-switch mb-4">

                <input type="hidden" name="tersedia" value="0">

                <input class="form-check-input" type="checkbox" id="edit_tersedia" name="tersedia" value="1">

                <label class="form-check-label">Tersedia</label>
            </div>


            <div class="mb-3">
                <label>Varian Produk</label>

                <div id="edit_varian_list"></div>

                <button type="button" id="btnAddVarianEdit" class="btn btn-outline-primary btn-sm mt-2">
                    + Tambah Varian
                </button>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>

        </form>
      </div>

    </div>
  </div>
</div>



{{-- ========================= --}}
{{--       PRODUCT GRID        --}}
{{-- ========================= --}}
<div class="product-grid">

    @foreach($produk as $p)
    <div class="product-card">

        {{-- Gambar --}}
        <div class="image-placeholder">
            @if($p->gambar)
                <img src="{{ asset('storage/'.$p->gambar) }}" style="width:100%; height:100%; object-fit:cover;">
            @endif
        </div>

        <div class="product-info">

            {{-- Kategori --}}
            <span class="tag">{{ $p->kategori }}</span>

            {{-- Switch Tersedia --}}
            <form action="{{ route('admin.produk.toggle', $p->id_produk) }}" method="POST" class="d-inline">
                @csrf
                <label class="switch">
                    <input type="checkbox" onchange="this.form.submit()" {{ $p->tersedia ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
            </form>

            <p class="status">{{ $p->tersedia ? 'Tersedia' : 'Tidak Tersedia' }}</p>

            {{-- Nama & Deskripsi --}}
            <h3>{{ $p->nama_produk }}</h3>
            <p class="desc">{{ $p->deskripsi }}</p>

            {{-- Varian --}}
            <div class="price">
                @foreach($p->varian as $v)
                    <p>{{ $v->nama_varian }} <span>Rp {{ number_format($v->harga) }}</span></p>
                @endforeach
            </div>

            {{-- Tombol --}}
            <div class="buttons">
                <button class="edit-btn"
                        data-id="{{ $p->id_produk }}"
                        data-nama="{{ $p->nama_produk }}"
                        data-deskripsi="{{ $p->deskripsi }}"
                        data-kategori="{{ $p->kategori }}"
                        data-tersedia="{{ $p->tersedia }}"
                        data-gambar="{{ $p->gambar }}"
                        data-varian='@json($p->varian->toArray())'
                        data-bs-toggle="modal" 
                        data-bs-target="#modalEditProduk">
                    Edit
                </button>
            </div>
                <form action="{{ route('produk.destroy', $p->id_produk) }}" 
                    method="POST" 
                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')" 
                    style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Hapus</button>
                </form>

        </div>
    </div>
    @endforeach

</div>

</main>


{{-- JS TAMBAH VARIAN --}}
<script>
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function () {

        const id        = this.dataset.id;
        const nama      = this.dataset.nama;
        const deskripsi = this.dataset.deskripsi;
        const kategori  = this.dataset.kategori;
        const tersedia  = Number(this.dataset.tersedia) === 1;

        let varian = [];

        try {
            varian = JSON.parse(this.dataset.varian);

            // Jika bukan array → jadikan array kosong
            if (!Array.isArray(varian)) {
                varian = [];
            }
        } catch (e) {
            varian = [];
        }

        // Set action form edit
        document.getElementById('formEditProduk').action = "/produk/" + id;

        // Isi input
        document.getElementById('edit_id').value         = id;
        document.getElementById('edit_nama').value       = nama;
        document.getElementById('edit_deskripsi').value  = deskripsi;
        document.getElementById('edit_kategori').value   = kategori;
        document.getElementById('edit_tersedia').checked = tersedia;

        // Isi varian list
        let container = document.getElementById('edit_varian_list');
        container.innerHTML = "";

        varian.forEach(v => {
            container.innerHTML += `
                <div class="d-flex gap-2 mb-2">
                    <input type="text"   name="varian_nama[]"  class="form-control" value="${v.nama_varian}">
                    <input type="number" name="varian_harga[]" class="form-control" value="${v.harga}">
                </div>
            `;
        });
    });
});

// Add varian baru
document.getElementById('btnAddVarianEdit').addEventListener('click', function () {
    let container = document.getElementById('edit_varian_list');

    container.innerHTML += `
        <div class="d-flex gap-2 mb-2">
            <input type="text" name="varian_nama[]"  class="form-control" placeholder="Nama Varian">
            <input type="number" name="varian_harga[]" class="form-control" placeholder="0">
        </div>
    `;
});
</script>



@endsection
