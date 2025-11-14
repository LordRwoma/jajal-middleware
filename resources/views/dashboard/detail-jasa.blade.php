@extends('layouts.dashboard')

@section('title', $jasa->nama)

@section('content')

<a href="{{ route('dashboard.katalog') }}" class="btn-back-custom">⭠ Kembali</a>

<div class="detail-wrapper">

    {{-- GAMBAR --}}
        <div class="detail-image"
            style="background-image: url('{{ asset("images/" . $jasa->gambar) }}');">
        </div>


    <div class="detail-right">

        <h2>{{ $jasa->nama }}</h2>
        <p class="subtitle">{{ $jasa->deskripsi }}</p>

        {{-- Variasi --}}
        @if($jasa->variasi->count() > 0)
            <label class="label">Pilih Ukuran/Paket</label>
            <select id="variasi" class="input-select">
                @foreach($jasa->variasi as $v)
                <option value="{{ $v->id }}" data-harga="{{ $v->harga }}">
                    {{ $v->nama_variasi }} (Rp {{ number_format($v->harga,0,',','.') }})
                </option>
                @endforeach
            </select>
        @endif

        {{-- BUKU (2 dropdown) --}}
        @if($jasa->id == 4)
            <label class="label">Pilih Bahan Isi Buku</label>
            <select id="bahan_isi" class="input-select">
                @foreach($bahanIsi as $b)
                <option value="{{ $b->id }}" data-harga="{{ $b->harga_bahan }}">
                    {{ $b->nama_bahan }}
                    ({{ $b->harga_bahan > 0 ? '+ Rp '.number_format($b->harga_bahan) : 'Gratis' }})
                </option>
                @endforeach
            </select>

            <label class="label">Pilih Bahan Cover</label>
            <select id="bahan_cover" class="input-select">
                @foreach($bahanCover as $c)
                <option value="{{ $c->id }}" data-harga="{{ $c->harga_bahan }}">
                    {{ $c->nama_bahan }}
                    ({{ $c->harga_bahan > 0 ? '+ Rp '.number_format($c->harga_bahan) : 'Gratis' }})
                </option>
                @endforeach
            </select>
        @else
            @if($bahanIsi->count() > 0)
            <label class="label">Pilih Bahan</label>
            <select id="bahan_isi" class="input-select">
                @foreach($bahanIsi as $b)
                <option value="{{ $b->id }}" data-harga="{{ $b->harga_bahan }}">
                    {{ $b->nama_bahan }}
                    ({{ $b->harga_bahan > 0 ? '+ Rp '.number_format($b->harga_bahan) : 'Gratis' }})
                </option>
                @endforeach
            </select>
            @endif
        @endif

        {{-- Warna --}}
        @if($jasa->warna->count() > 0)
        <label class="label">Pilih Warna</label>
        <select id="warna" class="input-select">
            @foreach($jasa->warna as $w)
            <option value="{{ $w->id }}" data-harga="{{ $w->harga_tinta }}">
                {{ $w->nama_warna }}
                ({{ $w->harga_tinta > 0 ? '+ Rp '.number_format($w->harga_tinta) : '' }})
            </option>
            @endforeach
        </select>
        @endif

        {{-- Upload File --}}
        <label class="label">Upload File (Opsional)</label>
        <div class="file-wrapper">
            <label for="file" class="custom-file">Upload File</label>
            <input type="file" id="file">
            <p class="file-info">Format PDF/DOCX/JPG — Maksimal 50 MB</p>
        </div>

        {{-- Jumlah --}}
        <p class="jumlah-info">Jumlah Rangkap</p>
        <div class="jumlah-box">
            <button id="minus" class="btn-jml">-</button>
            <input id="jumlah" type="number" value="1" min="1">
            <button id="plus" class="btn-jml">+</button>
        </div>

        <p class="total-harga">Total: <span id="total">Rp 0</span></p>

        <div class="button-group">
            <button class="btn-keranjang">Tambahkan ke Keranjang</button>
            <button class="btn-pesan">Buat Pesanan</button>
        </div>

    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/detail-jasa.css') }}">
<script src="{{ asset('js/detail-jasa.js') }}" defer></script>

@endsection