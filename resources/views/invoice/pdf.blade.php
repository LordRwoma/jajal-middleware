<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_code }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color:#111827;
            margin:0; padding:0;
        }

        .wrap { padding:18px; }

        .status-bar {
            background:#5ac257;
            height:55px;
            border-radius:12px 12px 0 0;
            text-align:center;
            padding-top:10px;
            color:#fff;
            font-size:18px;
            font-weight:bold;
        }

        .card {
            border:1px solid #e5e7eb;
            border-top:none;
            border-radius:0 0 12px 12px;
            padding:18px 18px 16px;
        }

        .center { text-align:center; }

        .store-title {
            font-size:15px;
            font-weight:800;
            margin:6px 0 2px;
        }

        .store-sub {
            font-size:11px;
            color:#6b7280;
            margin:0 0 8px;
            line-height:1.4;
        }

        .divider {
            border-top:1px dashed #d1d5db;
            margin:12px 0;
        }

        table.info {
            width:100%;
            border-collapse:collapse;
            font-size:12px;
        }
        table.info td { padding:3px 0; vertical-align:top; }
        .label { color:#6b7280; width:120px; }
        .value { font-weight:700; }
        .right { text-align:right; }

        .badge {
            display:inline-block;
            padding:2px 10px;
            font-size:11px;
            border-radius:999px;
            background:#fff7ed;
            color:#f59e0b;
            border:1px solid #fde68a;
            font-weight:700;
        }

        .section-title {
            font-size:13px;
            font-weight:800;
            color:#1f4f8b;
            margin:0 0 8px;
        }

        /* =========================
           TABEL ITEMS (KUNCI LAYOUT)
           ========================= */
        table.items {
            width:100%;
            border-collapse:collapse;
            font-size:12px;

            /* kunci perhitungan kolom */
            table-layout: fixed;
        }

        /* kunci lebar tiap kolom */
        table.items col.col-item    { width: 34%; }
        table.items col.col-note    { width: 38%; }
        table.items col.col-qty     { width: 8%;  }
        table.items col.col-price   { width: 10%; }
        table.items col.col-total   { width: 10%; }

        table.items th, table.items td {
            padding:8px 6px;
            border-bottom:1px solid #f3f4f6;
            vertical-align:top;
        }

        table.items thead th {
            font-weight:800;
            color:#111827;
        }

        /* header alignment */
        th.th-item { text-align:left; }
        th.th-note { text-align:left; padding-left:10px; }
        th.th-qty, th.th-price, th.th-total {
            text-align:right;
            padding-right:10px; /* kasih jarak ke kanan */
        }

        /* isi alignment */
        td.td-item { font-weight:700; }
        td.td-note {
            color:#6b7280;
            padding-left:10px;  /* geser catatan agak ke kanan biar rapi */
            line-height:1.5;

            /* biar teks panjang turun rapi, bukan ngedorong kolom */
            word-wrap: break-word;
            white-space: normal;
        }

        td.td-qty, td.td-price, td.td-total {
            text-align:right;
            white-space:nowrap;
            padding-right:10px;
            font-weight:700;
        }

        /* spacing antar kolom angka biar gak dempet */
        td.td-price { padding-left:6px; }
        td.td-total { padding-left:10px; }

        .note {
            margin-top:10px;
            background:#f1f5f9;
            padding:10px;
            border-radius:8px;
            font-size:11px;
            color:#374151;
            line-height:1.5;
        }
    </style>
</head>
<body>

@php
    $produkItems = $order->items ?? collect();
    $jasaItems   = $order->details ?? collect();
    $items = $produkItems->concat($jasaItems);

    $subtotal = $order->total
        ?? $items->sum(fn($it) => $it->harga_total ?? (($it->harga_satuan ?? 0) * ($it->qty ?? 1)));
@endphp

<div class="wrap">
    <div class="status-bar">✔</div>

    <div class="card">

        <div class="center">
            <div class="store-title">Fotocopy & Percetakan Roma</div>
            <div class="store-sub">
                Jl. Letjend Sutoyo No.4 No.21, Burengan, Kec. Pesantren, Kabupaten Kediri, Jawa Timur 64131
            </div>
        </div>

        <div class="divider"></div>

        <table class="info">
            <tr>
                <td class="label">Nomor Pesanan</td>
                <td class="value">{{ $order->order_code ?? ('ORD-'.$order->id) }}</td>
                <td class="label right">Tanggal</td>
                <td class="value right">{{ optional($order->created_at)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Nama Pelanggan</td>
                <td class="value">{{ $order->nama }}</td>
                <td class="label right">Nomor HP</td>
                <td class="value right">{{ $order->phone }}</td>
            </tr>
            <tr>
                <td class="label">Metode Pembayaran</td>
                <td class="value">{{ strtoupper($order->payment_method ?? 'cash') }}</td>
                <td class="label right">Status</td>
                <td class="right">
                    <span class="badge">{{ $order->status ?? 'Pesanan Baru' }}</span>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="section-title">Detail Pesanan</div>

        <table class="items">
            <colgroup>
                <col class="col-item">
                <col class="col-note">
                <col class="col-qty">
                <col class="col-price">
                <col class="col-total">
            </colgroup>

            <thead>
                <tr>
                    <th class="th-item">Item</th>
                    <th class="th-note">Catatan</th>
                    <th class="th-qty">Qty</th>
                    <th class="th-price">Harga</th>
                    <th class="th-total">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $it)
                    @php
                        $isProduk = !empty($it->produk) || !empty($it->produk_id);
                        $isJasa   = !empty($it->jasa)   || !empty($it->jasa_id);

                        $namaItem = $isProduk
                            ? ($it->produk->nama_produk ?? 'Produk')
                            : ($it->jasa->nama ?? 'Jasa');

                        $namaVarian = $it->varian->nama_varian
                            ?? $it->variasi->nama_variasi
                            ?? null;

                        $qty = $it->qty ?? 1;
                        $hargaSatuan = $it->harga_satuan
                            ?? ($it->varian->harga ?? $it->variasi->harga ?? 0);
                        $hargaTotal = $it->harga_total ?? ($hargaSatuan * $qty);

                        $bahanIsi   = $it->bahanIsi   ?? null;
                        $bahanCover = $it->bahanCover ?? null;
                        $warna      = $it->warna      ?? null;

                        $catatan = [];
                        if($namaVarian) $catatan[] = "Varian: $namaVarian";
                        if($isJasa && $bahanIsi) $catatan[] =
                            ($bahanCover ? "Bahan Isi: " : "Bahan: ").$bahanIsi->nama_bahan;
                        if($isJasa && $bahanCover) $catatan[] = "Bahan Cover: ".$bahanCover->nama_bahan;
                        if($isJasa && $warna) $catatan[] = "Warna: ".$warna->nama_warna;

                        $catatanText = implode(", ", $catatan);
                        if($catatanText === "") $catatanText = "-";
                    @endphp

                    <tr>
                        <td class="td-item">{{ $namaItem }}</td>
                        <td class="td-note">{{ $catatanText }}</td>
                        <td class="td-qty">{{ $qty }}</td>
                        <td class="td-price">Rp {{ number_format($hargaSatuan,0,',','.') }}</td>
                        <td class="td-total">Rp {{ number_format($hargaTotal,0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table style="width:100%; font-size:13px; font-weight:800;">
            <tr>
                <td>Total Pembayaran</td>
                <td class="right" style="color:#1f4f8b;">
                    Rp {{ number_format($subtotal,0,',','.') }}
                </td>
            </tr>
        </table>

        <div class="note">
            <b>Total Pembayaran</b><br>
            Pesanan akan diproses dan anda akan dihubungi via WhatsApp untuk informasi lebih lanjut.
            Pembayaran dilakukan saat pengambilan.
        </div>

    </div>
</div>

</body>
</html>
