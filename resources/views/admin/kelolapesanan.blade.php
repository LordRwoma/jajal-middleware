@extends('layouts.dashboardadmin')

@section('title', 'Kelola Pesanan - SiRoma')

@section('content')
<aside class="sidebar">
    <div class="text-center py-4">
        <img src="img/robot.png" alt="logo" class="sidebar-logo mb-2">
        <h6 class="text-white fw-bold">SI<span class="text-light">Roma</span></h6>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolaproduk') }}"class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolajasa') }}" class="nav-link"><i class="bi bi-gear"></i> Kelola Jasa</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolapesanan') }}" class="nav-link active"><i class="bi bi-bag"></i> Kelola Pesanan</a></li>
        <li class="nav-item"><a href="{{ route('admin.kelolakeuangan') }}" class="nav-link"><i class="bi bi-cash-coin"></i> Kelola Keuangan</a></li>
        <li class="nav-item mt-auto"><a href="{{route('dashboard')}}" class="nav-link logout"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
      </ul>
    </ul>
</aside>

<div class="main-content">

    <div class="search-container">
        <input type="text" placeholder="Search........">
        <button>🔍</button>
    </div>

    <div class="page-header">
        <div class="title-with-icon">
            <div class="icon-box">🛍️</div>
            <h1>Kelola Pesanan</h1>
        </div>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="showTab('baru')">Pesanan Baru</button>
        <button class="tab" onclick="showTab('proses')">Di Proses</button>
        <button class="tab" onclick="showTab('ambil')">Siap Diambil</button>
        <button class="tab" onclick="showTab('selesai')">Selesai</button>
    </div>


    {{-- ============================ --}}
    {{--   TAB : PESANAN BARU        --}}
    {{-- ============================ --}}
<div id="tab-baru" class="tab-content active">

    @forelse ($baru as $o)
    <div class="order-card">
        <div class="order-info">
            <h6>{{ $o->order_code }}</h6>
            <p>Pelanggan: <b>{{ $o->nama }}</b> | {{ $o->phone }}</p>
            <p><small>{{ $o->items->count() }} item • {{ $o->created_at->format('d/m/Y') }}</small></p>
            <p>Total: 
                <span class="text-success">Rp {{ number_format($o->items->sum(fn($i) => $i->harga * $i->qty)) }}</span> 
                ({{ strtoupper($o->payment_method) }})
            </p>
        </div>
        <div class="order-buttons">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $o->id }}">
                Detail Pesanan
            </button>

            <form action="{{ route('order.updateStatus', $o->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="proses">
                <button class="btn btn-success">Proses Pesanan</button>
            </form>

            <form action="{{ route('order.destroy', $o->id) }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada pesanan baru.</p>
    @endforelse

</div>




    {{-- ============================ --}}
    {{--   TAB : PROSES              --}}
    {{-- ============================ --}}
   <div id="tab-proses" class="tab-content">
    @forelse ($proses as $o)
    <div class="order-card">
        <div class="order-info">
            <h6>{{ $o->order_code }}</h6>
            <p>Pelanggan: <b>{{ $o->nama }}</b> | {{ $o->phone }}</p>
            <p><small>{{ $o->items->count() }} item • {{ $o->created_at->format('d/m/Y') }}</small></p>
            <p>Total: <span class="text-success">
                Rp {{ number_format($o->items->sum(fn($i) => $i->harga * $i->qty)) }}
            </span></p>
        </div>
        <div class="order-buttons">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $o->id }}">
                Detail Pesanan
            </button>

            <form action="{{ route('order.updateStatus', $o->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="siap">
                <button class="btn btn-success">Tandai Siap Diambil</button>
            </form>
        </div>
    </div>
    @empty
    <p class="text-muted">Tidak ada pesanan diproses.</p>
    @endforelse
</div>



    {{-- ============================ --}}
    {{--   TAB : SIAP DIAMBIL        --}}
    {{-- ============================ --}}
    <div id="tab-ambil" class="tab-content">
    @forelse ($ambil as $o)
    <div class="order-card">
        <div class="order-info">
            <h6>{{ $o->order_code }}</h6>
            <p>Pelanggan: <b>{{ $o->nama }}</b> | {{ $o->phone }}</p>
            <p><small>{{ $o->items->count() }} item • {{ $o->created_at->format('d/m/Y') }}</small></p>
            <p>Total: <span class="text-success">
                Rp {{ number_format($o->items->sum(fn($i) => $i->harga * $i->qty)) }}
            </span></p>
        </div>
        <div class="order-buttons">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $o->id }}">
                Detail Pesanan
            </button>

            <form action="{{ route('order.updateStatus', $o->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="selesai">
                <button class="btn btn-success">Tandai Selesai</button>
            </form>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada pesanan siap diambil.</p>
    @endforelse
</div>




    {{-- ============================ --}}
    {{--   TAB : SELESAI             --}}
    {{-- ============================ --}}
    <div id="tab-selesai" class="tab-content">
    @forelse ($selesai as $o)
    <div class="order-card">
        <div class="order-info">
            <h6>{{ $o->order_code }}</h6>
            <p>Pelanggan: <b>{{ $o->nama }}</b> | {{ $o->phone }}</p>
            <p><small>{{ $o->items->count() }} item • {{ $o->created_at->format('d/m/Y') }}</small></p>
            <p>Total: <span class="text-success">
                Rp {{ number_format($o->items->sum(fn($i) => $i->harga * $i->qty)) }}
            </span></p>
        </div>
        <div class="order-buttons">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $o->id }}">
                Detail Pesanan
            </button>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada pesanan selesai.</p>
    @endforelse
</div>


</div>

@foreach ([$baru, $proses, $ambil, $selesai] as $list)
    @foreach ($list as $o)

<div class="modal fade" id="modalDetail{{ $o->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                {{-- ROW 1 --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><b>Nomor Pesanan</b><br>{{ $o->order_code }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p>
                            <b>Status</b><br>
                            <span class="badge-status">{{ ucfirst($o->status) }}</span>
                        </p>
                    </div>
                </div>

                {{-- ROW 2 --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><b>Nama Pelanggan</b><br>{{ $o->nama }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><b>Nomor HP</b><br>{{ $o->phone }}</p>
                    </div>
                </div>

                {{-- ROW 3 --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><b>Tanggal Pesanan</b><br>{{ $o->created_at->format('d/m/Y, H:i:s') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><b>Metode Pembayaran</b><br>{{ ucfirst($o->payment_method) }}</p>
                    </div>
                        <p><b>Bukti Pembayaran</b>
                            @if ($o->bukti)
                                <img src="{{ asset('storage/' . $o->bukti) }}" width="150">
                            @endif</p>
                </div>

                <h6 class="fw-bold mb-2">Detail Item</h6>

                {{-- ITEM BOX --}}
                <div class="item-box mb-3">
                    @foreach ($o->items as $item)
                    <div class="item-row">
                        <div>
                            <div class="item-row">

    <div>

        {{-- Label Produk/Jasa --}}
        @if ($item->produk)
            <span class="badge bg-secondary mb-1">Produk</span>
            <p class="item-name mb-0">{{ $item->produk->nama_produk }}</p>

            {{-- Varian Produk --}}
            @if ($item->varian)
                <small class="text-muted">Varian: {{ $item->varian->nama_varian }}</small><br>
            @endif

        @elseif ($item->jasa)
            <span class="badge bg-info mb-1">Jasa</span>
            <p class="item-name mb-0">{{ $item->jasa->nama }}</p>

            {{-- Variasi Jasa --}}
            @if ($item->variasi)
                <small class="text-muted">Variasi: {{ $item->variasi->nama_variasi }}</small><br>
            @endif

            {{-- Warna --}}
            @if ($item->warna)
                <small class="text-muted">Warna: {{ $item->warna->nama_warna }}</small><br>
            @endif

            {{-- Bahan isi --}}
            @if ($item->bahanIsi)
                <small class="text-muted">Isi: {{ $item->bahanIsi->nama_bahan }}</small><br>
            @endif
            
            {{-- Bahan cover --}}
            @if ($item->bahanCover)
                <small class="text-muted">Cover: {{ $item->bahanCover->nama_bahan }}</small><br>
            @endif
        @endif

        {{-- Qty dan harga --}}
        <small class="text-muted">
            {{ $item->qty }}x @ Rp {{ number_format($item->harga) }}
        </small>

    </div>

    <div class="fw-bold text-primary">
        Rp {{ number_format($item->qty * $item->harga) }}
    </div>
</div>

                            {{-- Qty dan harga --}}
                            <small class="text-muted">
                                {{ $item->qty }}x @ Rp {{ number_format($item->harga) }}
                            </small>    
                        </div>

                        <div class="fw-bold text-primary">
                            Rp {{ number_format($item->qty * $item->harga) }}
                        </div>
                    </div>
                    @endforeach
                </div>

                <p class="total-payment-label">Total Pembayaran</p>
                <p class="total-payment-value">
                    Rp {{ number_format($o->items->sum(fn($i) => $i->harga * $i->qty)) }}
                </p>

            </div>

            <div class="modal-footer">

                {{-- BUTTON AUTOMATIS SESUAI STATUS --}}
                @if ($o->status === 'baru')
                    <form action="{{ route('order.updateStatus', $o->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="proses">
                        <button class="btn btn-success">Proses Pesanan</button>
                    </form>
                @elseif ($o->status === 'proses')
                    <form action="{{ route('order.updateStatus', $o->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="siap">
                        <button class="btn btn-success">Tandai Siap Diambil</button>
                    </form>
                @elseif ($o->status === 'siap')
                    <form action="{{ route('order.updateStatus', $o->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="selesai">
                        <button class="btn btn-success">Tandai Selesai</button>
                    </form>
                @endif

                {{-- WA BUTTON --}}
                <a href="https://wa.me/{{ $o->phone }}" target="_blank" class="btn btn-secondary">
                    Hubungi via WhatsApp
                </a>

                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>

            </div>

        </div>
    </div>
</div>

    @endforeach
@endforeach

<script>
function showTab(tab) {
    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

    document.querySelector(`[onclick="showTab('${tab}')"]`).classList.add('active');
    document.getElementById(`tab-${tab}`).classList.add('active');
}
</script>



@endsection
