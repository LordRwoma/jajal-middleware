<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use App\Models\Keranjang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $sessionId = Session::getId();

        $keranjang = Keranjang::with(['jasa', 'variasi', 'bahan_isi', 'bahan_cover', 'warna'])
            ->where('session_id', $sessionId)
            ->get();

        $subtotal = $keranjang->sum('harga_total');

        return view('dashboard.checkout', compact('keranjang', 'subtotal'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name'   => 'required|string|max:191',
            'customer_phone'  => 'required|string|max:50',
            'payment_method' => 'required|in:cash,qris',
            'payment_proof'  => 'required_if:payment_method,qris|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $sessionId = Session::getId();

        $keranjang = Keranjang::where('session_id', $sessionId)->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('dashboard.checkout')
                ->with('error', 'Keranjang kosong. Silakan pilih layanan terlebih dahulu.');
        }

        $paymentProofPath = null;
        if ($validated['payment_method'] === 'qris' && $request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $ext  = $file->getClientOriginalExtension();
            $fileName = 'payment-' . now()->timestamp . '-' . Str::random(12) . '.' . $ext;
            $storageKey = 'payments/' . $fileName;

            Storage::disk('s3')->put($storageKey, file_get_contents($file->getRealPath()), [
                'visibility' => 'public',
                'ContentType' => $file->getMimeType(),
            ]);

            $paymentProofPath = $storageKey;
        }

        // TODO: save order header & detail here if needed.

        foreach ($keranjang as $item) {
            $this->deleteStoredFile($item->file_path);
            $item->delete();
        }

        return redirect()->route('dashboard.checkout')
            ->with('checkout_success', 'Pesanan berhasil dibuat! Kami segera memprosesnya.')
            ->with('keranjang_cleared', true)
            ->with('payment_proof_path', $paymentProofPath);
    }

    protected function deleteStoredFile(?string $storedPath): void
    {
        $storageKey = $this->resolveStorageKey($storedPath);

        if ($storageKey) {
            Storage::disk('s3')->delete($storageKey);
        }
    }

    protected function resolveStorageKey(?string $storedValue): ?string
    {
        if (!$storedValue) {
            return null;
        }

        if (!Str::startsWith($storedValue, ['http://', 'https://'])) {
            return ltrim($storedValue, '/');
        }

        $path = trim(parse_url($storedValue, PHP_URL_PATH) ?? '', '/');
        $bucket = config('filesystems.disks.s3.bucket');

        if ($bucket && Str::startsWith($path, $bucket . '/')) {
            return substr($path, strlen($bucket) + 1);
        }

        return $path ?: null;
    }
}
