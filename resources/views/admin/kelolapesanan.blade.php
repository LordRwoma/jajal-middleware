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
            <a href="{{ route('order.show', $o->id) }}" class="btn btn-primary">Detail Pesanan</a>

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
            <a href="{{ route('order.show', $o->id) }}" class="btn btn-primary">Detail</a>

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
            <a href="{{ route('order.show', $o->id) }}" class="btn btn-primary">Detail</a>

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
            <a href="{{ route('order.show', $o->id) }}" class="btn btn-primary">Lihat Detail</a>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada pesanan selesai.</p>
    @endforelse
</div>


</div>
<script>
function showTab(tab) {
    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

    document.querySelector(`[onclick="showTab('${tab}')"]`).classList.add('active');
    document.getElementById(`tab-${tab}`).classList.add('active');
}
</script>

@endsection
