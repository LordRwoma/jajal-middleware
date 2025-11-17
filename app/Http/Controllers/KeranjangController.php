<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Keranjang;
use App\Models\Jasa;
use App\Models\JasaVariasi;
use App\Models\JasaBahan;
use App\Models\JasaWarna;

class KeranjangController extends Controller
{
    public function index()
    {
        $sessionId = Session::getId();

        $keranjang = Keranjang::with([
            'jasa',
            'variasi',
            'bahan_isi',
            'bahan_cover',
            'warna'
        ])
        ->where('session_id', $sessionId)
        ->get();

        return view('dashboard.keranjang', compact('keranjang'));
    }

    public function tambah(Request $request)
    {
        $sessionId = Session::getId();

        $validated = $request->validate([
            'jasa_id'        => 'required|exists:jasa,id',
            'variasi_id'     => 'nullable|exists:jasa_variasi,id',
            'bahan_isi_id'   => 'nullable|exists:jasa_bahan,id',
            'bahan_cover_id' => 'nullable|exists:jasa_bahan,id',
            'warna_id'       => 'nullable|exists:jasa_warna,id',
            'qty'            => 'required|integer|min:1',
            'page_count'     => 'nullable|integer|min:1',
            'file_path'      => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:51200',
        ], [
            'file_path.required' => 'Upload file wajib diisi.',
            'file_path.mimes' => 'Format file harus PDF/DOC/DOCX/JPG/PNG.',
            'file_path.max'   => 'Ukuran file maksimal 50MB.'
        ]);

        $jasa = Jasa::findOrFail($validated['jasa_id']);
        $pageCount = max((int) ($validated['page_count'] ?? 1), 1);

        $variasiId = $validated['variasi_id'] ?? null;
        $warnaId   = $validated['warna_id'] ?? null;
        $bahanIsiID   = $validated['bahan_isi_id'] ?? null;
        $bahanCoverID = $validated['bahan_cover_id'] ?? null;

        $variasiPrice = optional(JasaVariasi::find($variasiId))->harga ?? 0;
        $warnaPrice   = optional(JasaWarna::find($warnaId))->harga_tinta ?? 0;

        $bahanIsiPrice   = 0;
        $bahanCoverPrice = 0;

        if ($jasa->id == 4) {
            $bahanIsiPrice   = optional(JasaBahan::find($bahanIsiID))->harga_bahan ?? 0;
            $bahanCoverPrice = optional(JasaBahan::find($bahanCoverID))->harga_bahan ?? 0;
        } else {
            $bahanIsiPrice = optional(JasaBahan::find($bahanIsiID))->harga_bahan ?? 0;
            $bahanCoverID  = null;
        }

        $pageCount = $validated['page_count'] ?? 1;

        $hargaPerHalaman = $variasiPrice + $bahanIsiPrice + $bahanCoverPrice + $warnaPrice;
        $hargaSatuan = $hargaPerHalaman * $pageCount; // harga per rangkap dokumen
        $hargaTotal  = $hargaSatuan * $validated['qty'];

        $storedFile = null;

        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $ext  = $file->getClientOriginalExtension();
            $fileName = 'file-' . now()->timestamp . '-' . Str::random(12) . '.' . $ext;
            $storageKey = 'uploads/' . $fileName;

            Storage::disk('s3')->put($storageKey, file_get_contents($file->getRealPath()), [
                'visibility' => 'public',
                'ContentType' => $file->getMimeType(),
            ]);

            $storedFile = $storageKey;
        }

        Keranjang::create([
            'session_id'     => $sessionId,
            'produk_id'      => null,
            'jasa_id'        => $validated['jasa_id'],
            'variasi_id'     => $variasiId,
            'bahan_isi_id'   => $bahanIsiID,
            'bahan_cover_id' => $bahanCoverID,
            'warna_id'       => $warnaId,
            'file_path'      => $storedFile,
            'page_count'     => $pageCount,
            'qty'            => $validated['qty'],
            'harga_satuan'   => $hargaSatuan,
            'harga_total'    => $hargaTotal
        ]);

        $targetRoute = $request->input('action') === 'pesan'
            ? 'dashboard.checkout'
            : 'dashboard.keranjang';

        $message = $request->input('action') === 'pesan'
            ? 'Item berhasil ditambahkan. Lanjut ke checkout.'
            : 'Item berhasil ditambahkan ke keranjang.';

        return redirect()->route($targetRoute)
            ->with('success', $message);
    }

    public function updateQty(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $item = $this->findSessionItem($id);
        $item->qty = $data['qty'];
        $item->harga_total = $item->harga_satuan * $data['qty'];
        $item->save();

        return response()->json([
            'message' => 'Jumlah berhasil diperbarui.',
            'harga_total' => $item->harga_total,
        ]);
    }

    public function hapus(int $id): JsonResponse
    {
        $item = $this->findSessionItem($id);

        $this->deleteStoredFile($item->file_path);

        $item->delete();

        return response()->json([
            'message' => 'Item berhasil dihapus.',
        ]);
    }

    protected function findSessionItem(int $id): Keranjang
    {
        $sessionId = Session::getId();

        return Keranjang::where('session_id', $sessionId)
            ->where('id', $id)
            ->firstOrFail();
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
