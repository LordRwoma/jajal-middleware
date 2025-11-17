@extends('layouts.dashboard')

@section('title', $jasa->nama)

@section('content')

<a href="{{ route('dashboard.katalog') }}" class="btn-back-custom">
    &larr; Kembali
</a>

<div class="detail-wrapper">

    {{-- GAMBAR JASA --}}
    <div class="detail-image"
        style="background-image: url('{{ asset('images/' . strtolower(str_replace(' ', '', $jasa->nama)) . '.png') }}');">
    </div>

    <div class="detail-right">

        <h2>{{ $jasa->nama }}</h2>
        <p class="subtitle">{{ $jasa->deskripsi }}</p>

        {{-- FORM --}}
        <form action="{{ route('dashboard.keranjang.tambah') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($errors->any())
                <div class="form-alert form-alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- HIDDEN INPUT --}}
            <input type="hidden" name="jasa_id" value="{{ $jasa->id }}">
            <input type="hidden" id="input_variasi" name="variasi_id">

            <input type="hidden" id="input_bahan_isi" name="bahan_isi_id">
            <input type="hidden" id="input_bahan_cover" name="bahan_cover_id">

            <input type="hidden" id="input_warna" name="warna_id">
            <input type="hidden" id="input_qty" name="qty" value="1">
            <input type="hidden" id="input_page_count" name="page_count" value="1">

            {{-- VARIASI --}}
            @if($jasa->variasi->count() > 0)
                <label class="label">Pilih Ukuran/Paket</label>
                <select id="variasi" class="input-select">
                    @foreach($jasa->variasi as $v)
                        <option value="{{ $v->id }}" data-harga="{{ $v->harga }}">
                            {{ $v->nama_variasi }} (Rp {{ number_format($v->harga, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            @endif


            {{-- BUKU: bahan_isi + bahan_cover --}}
            @if($jasa->id == 4)

                <label class="label">Pilih Bahan Isi Buku</label>
                <select id="bahan_isi" class="input-select">
                    @foreach($bahanIsi as $b)
                        <option value="{{ $b->id }}" data-harga="{{ $b->harga_bahan }}">
                            {{ $b->nama_bahan }} 
                            ({{ $b->harga_bahan > 0 ? '+ Rp ' . number_format($b->harga_bahan) : 'Gratis' }})
                        </option>
                    @endforeach
                </select>

                <label class="label">Pilih Bahan Cover Buku</label>
                <select id="bahan_cover" class="input-select">
                    @foreach($bahanCover as $c)
                        <option value="{{ $c->id }}" data-harga="{{ $c->harga_bahan }}">
                            {{ $c->nama_bahan }}
                            ({{ $c->harga_bahan > 0 ? '+ Rp ' . number_format($c->harga_bahan) : 'Gratis' }})
                        </option>
                    @endforeach
                </select>

            @else

                {{-- NON-BUKU: satu bahan --}}
                @if($bahanIsi->count() > 0)
                    <label class="label">Pilih Bahan</label>
                    <select id="bahan_single" class="input-select">
                        @foreach($bahanIsi as $b)
                            <option value="{{ $b->id }}" data-harga="{{ $b->harga_bahan }}">
                                {{ $b->nama_bahan }} 
                                ({{ $b->harga_bahan > 0 ? '+ Rp ' . number_format($b->harga_bahan) : 'Gratis' }})
                            </option>
                        @endforeach
                    </select>
                @endif

            @endif


            {{-- WARNA --}}
            @if($jasa->warna->count() > 0)
                <label class="label">Pilih Warna</label>
                <select id="warna" class="input-select">
                    @foreach($jasa->warna as $w)
                        <option value="{{ $w->id }}" data-harga="{{ $w->harga_tinta }}">
                            {{ $w->nama_warna }} 
                            ({{ $w->harga_tinta > 0 ? '+ Rp ' . number_format($w->harga_tinta) : '' }})
                        </option>
                    @endforeach
                </select>
            @endif


            {{-- UPLOAD FILE --}}
            <label class="label">Upload File (Wajib)</label>
            <div class="file-wrapper">
                <label for="file" class="custom-file">Upload File</label>
                <input type="file" name="file_path" id="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <p class="file-info">Wajib upload. Format PDF/DOC/DOCX/JPG/PNG - Maksimal 50 MB</p>
                <p id="file-error" class="error-text" style="display:none;">File wajib diupload.</p>
                @error('file_path')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            {{-- INFORMASI HALAMAN PDF --}}
            <div id="info-halaman" style="display:none; margin-top:6px; font-size:14px; color:#555;">
                Jumlah halaman terdeteksi: <b id="jumlah-halaman-text">1</b>
            </div>


            {{-- JUMLAH --}}
            <p class="jumlah-info">Jumlah Rangkap</p>
            <div class="jumlah-box">
                <button id="minus" type="button" class="btn-jml">-</button>
                <input id="jumlah" type="number" value="1" min="1">
                <button id="plus" type="button" class="btn-jml">+</button>
            </div>

            <p class="total-harga">
                Total: <span id="total">Rp 0</span>
            </p>

            {{-- TOMBOL --}}
            <div class="button-group">
                <button type="submit" name="action" value="keranjang" class="btn-submit btn-keranjang">
                    Tambahkan ke Keranjang
                </button>

                <button type="submit" name="action" value="pesan" class="btn-submit btn-pesan">
                    Buat Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/detail-jasa.css') }}">
<script src="{{ asset('js/detail-jasa.js') }}" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>

@endsection
