<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function show($id)
    {
        $order = Order::with([
            'items.produk',
            'items.varian',
            'details.jasa',
            'details.variasi',
            'details.bahanIsi',
            'details.bahanCover',
            'details.warna',
        ])->findOrFail($id);

        return view('invoice.show', compact('order'));
    }

    public function download($id)
    {
        $order = Order::with([
            'items.produk',
            'items.varian',
            'details.jasa',
            'details.variasi',
            'details.bahanIsi',
            'details.bahanCover',
            'details.warna',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('invoice.pdf', compact('order'));
        return $pdf->download("Invoice_{$order->order_code}.pdf");
    }
}
