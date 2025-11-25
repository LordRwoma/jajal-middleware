<div class="order-card">
    @php
        // 🔹 Gabungkan produk + jasa
        $produkItems = $order->items ?? collect();
        $jasaItems   = $order->details ?? collect();

        $totalItems  = $produkItems->count() + $jasaItems->count();
        $totalHarga  = $order->grand_total ?? $order->total ?? 0;
    @endphp

    <div class="order-info">
        <h6>{{ $order->order_code ?? 'ORD-' . $order->id }}</h6>

        <p>
            Pelanggan: <b>{{ $order->nama }}</b> | {{ $order->phone }}
        </p>

        <p>
            <small>
                {{ $totalItems }} item &bull; {{ $order->created_at->format('d/m/Y') }}
            </small>
        </p>

        <p>
            Total:
            <span class="text-success">
                Rp {{ number_format($totalHarga, 0, ',', '.') }}
            </span>
            ({{ strtoupper($order->payment_method) }})
        </p>
    </div>

    <div class="order-buttons">
        <a class="btn btn-primary" href="{{ route('order.show', $order->id) }}">
            Detail Pesanan
        </a>

        @if ($nextStatus)
            <form action="{{ route('order.updateStatus', $order->id) }}" method="POST" style="display:inline">
                @csrf
                <input type="hidden" name="status" value="{{ $nextStatus }}">
                <button class="btn btn-success">{{ $nextLabel }}</button>
            </form>
        @endif

        <form action="{{ route('order.destroy', $order->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>
