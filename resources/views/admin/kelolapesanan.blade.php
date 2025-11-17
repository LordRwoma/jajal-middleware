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
        <button>&#128269;</button>
    </div>

    <div class="page-header">
        <div class="title-with-icon">
            <div class="icon-box">&#128722;</div>
            <h1>Kelola Pesanan</h1>
        </div>
    </div>

    <div class="tabs">
        <button class="tab active" onclick="showTab('baru')">Pesanan Baru</button>
        <button class="tab" onclick="showTab('proses')">Di Proses</button>
        <button class="tab" onclick="showTab('ambil')">Siap Diambil</button>
        <button class="tab" onclick="showTab('selesai')">Selesai</button>
    </div>

    {{-- TAB : PESANAN BARU --}}
    <div id="tab-baru" class="tab-content active">
        @forelse ($baru as $o)
            @include('admin.partials.order-card', ['order' => $o, 'nextStatus' => 'proses', 'nextLabel' => 'Proses Pesanan'])
        @empty
            <p class="text-muted">Belum ada pesanan baru.</p>
        @endforelse
    </div>

    {{-- TAB : PROSES --}}
    <div id="tab-proses" class="tab-content">
        @forelse ($proses as $o)
            @include('admin.partials.order-card', ['order' => $o, 'nextStatus' => 'siap', 'nextLabel' => 'Tandai Siap Diambil'])
        @empty
            <p class="text-muted">Belum ada pesanan dalam proses.</p>
        @endforelse
    </div>

    {{-- TAB : SIAP DIAMBIL --}}
    <div id="tab-ambil" class="tab-content">
        @forelse ($ambil as $o)
            @include('admin.partials.order-card', ['order' => $o, 'nextStatus' => 'selesai', 'nextLabel' => 'Tandai Selesai'])
        @empty
            <p class="text-muted">Belum ada pesanan yang siap diambil.</p>
        @endforelse
    </div>

    {{-- TAB : SELESAI --}}
    <div id="tab-selesai" class="tab-content">
        @forelse ($selesai as $o)
            @include('admin.partials.order-card', ['order' => $o, 'nextStatus' => null, 'nextLabel' => null])
        @empty
            <p class="text-muted">Belum ada pesanan selesai.</p>
        @endforelse
    </div>
</div>

@endsection

@push('scripts')
<script>
function showTab(tab) {
    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));
    document.querySelector(`[onclick="showTab('${tab}')"]`).classList.add('active');
    document.getElementById(`tab-${tab}`).classList.add('active');
}
</script>
@endpush
