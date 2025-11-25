<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Keranjang;
use App\Models\Jasa;
use App\Models\JasaVariasi;
use App\Models\JasaBahan;
use App\Models\JasaWarna;
use App\Models\Produk;
use App\Models\VarianProduk;

class KeranjangController extends Controller
{
    public function index()
    {
        $query = Keranjang::with([
            'jasa',
            'variasi',
            'bahan_isi',
            'bahan_cover',
            'warna',
            'produk',
            'varian'
        ]);

        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        $keranjang = $query->get();

        return view('dashboard.keranjang', compact('keranjang'));
    }

    /**
     * Menentukan pemilik keranjang:
     * - Kalau sudah login → pakai user_id
     * - Kalau guest → pakai session_id
     */
    protected function keranjangOwner(): array
    {
        return [
            'user_id'    => auth()->check() ? auth()->id() : null,
            'session_id' => auth()->check() ? null : session()->getId(),
        ];
    }

    public function tambah(Request $request)
    {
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
            'file_path.mimes'    => 'Format file harus PDF/DOC/DOCX/JPG/PNG.',
            'file_path.max'      => 'Ukuran file maksimal 50MB.'
        ]);

        $jasa      = Jasa::findOrFail($validated['jasa_id']);
        $pageCount = max((int) ($validated['page_count'] ?? 1), 1);

        $variasiId    = $validated['variasi_id'] ?? null;
        $warnaId      = $validated['warna_id'] ?? null;
        $bahanIsiID   = $validated['bahan_isi_id'] ?? null;
        $bahanCoverID = $validated['bahan_cover_id'] ?? null;

        $variasiPrice    = optional(JasaVariasi::find($variasiId))->harga ?? 0;
        $warnaPrice      = optional(JasaWarna::find($warnaId))->harga_tinta ?? 0;
        $bahanIsiPrice   = optional(JasaBahan::find($bahanIsiID))->harga_bahan ?? 0;
        $bahanCoverPrice = ($jasa->id == 4)
            ? optional(JasaBahan::find($bahanCoverID))->harga_bahan ?? 0
            : 0;

        $hargaPerHalaman = $variasiPrice + $bahanIsiPrice + $bahanCoverPrice + $warnaPrice;
        $hargaSatuan     = $hargaPerHalaman * $pageCount;
        $hargaTotal      = $hargaSatuan * $validated['qty'];

        $storedFile = null;

        if ($request->hasFile('file_path')) {
            $file       = $request->file('file_path');
            $ext        = $file->getClientOriginalExtension();
            $fileName   = 'file-' . now()->timestamp . '-' . Str::random(12) . '.' . $ext;
            $storageKey = 'uploads/' . $fileName;

            Storage::disk('s3')->put($storageKey, file_get_contents($file->getRealPath()), [
                'visibility'  => 'public',
                'ContentType' => $file->getMimeType(),
            ]);

            $storedFile = $storageKey;
        }

        $owner = $this->keranjangOwner();

        Keranjang::create([
            'user_id'        => $owner['user_id'],
            'session_id'     => $owner['session_id'],

            'id_produk'      => null,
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

        return redirect()
            ->route('dashboard.keranjang')
            ->with('success', 'Item berhasil ditambahkan ke keranjang.');
    }

    public function updateQty(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $ownerUserId = auth()->id();
        $sessionId   = session()->getId();

        $item = Keranjang::where(function ($q) use ($ownerUserId, $sessionId) {
                if ($ownerUserId) {
                    $q->where('user_id', $ownerUserId);
                } else {
                    $q->where('session_id', $sessionId);
                }
            })
            ->where('id', $id)
            ->firstOrFail();

        $item->qty         = $request->qty;
        $item->harga_total = $item->harga_satuan * $request->qty;
        $item->save();

        return response()->json([
            'message'     => 'Jumlah berhasil diperbarui.',
            'harga_total' => $item->harga_total,
        ]);
    }

    public function hapus(int $id): JsonResponse
    {
        $ownerUserId = auth()->id();
        $sessionId   = session()->getId();

        $item = Keranjang::where(function ($q) use ($ownerUserId, $sessionId) {
                if ($ownerUserId) {
                    $q->where('user_id', $ownerUserId);
                } else {
                    $q->where('session_id', $sessionId);
                }
            })
            ->where('id', $id)
            ->firstOrFail();

        if ($item->file_path) {
            Storage::disk('s3')->delete($item->file_path);
        }

        $item->delete();

        return response()->json(['message' => 'Item berhasil dihapus.']);
    }

    public function addProduk(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id_produk',
            'varian_id' => 'required|exists:varian_produk,id_varian',
            'qty'       => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $varian = VarianProduk::findOrFail($request->varian_id);

        $owner = $this->keranjangOwner();

        Keranjang::create([
            'user_id'      => $owner['user_id'],
            'session_id'   => $owner['session_id'],

            'id_produk'    => $produk->id_produk,
            'varian_id'    => $varian->id_varian,
            'qty'          => $request->qty,
            'harga_satuan' => $varian->harga,
            'harga_total'  => $varian->harga * $request->qty,
        ]);

        return redirect()
            ->route('dashboard.keranjang')
            ->with('success', 'Produk masuk ke keranjang!');
    }

    public function beli($id)
    {
        $produk = Produk::findOrFail($id);
        $owner  = $this->keranjangOwner();

        Keranjang::create([
            'user_id'      => $owner['user_id'],
            'session_id'   => $owner['session_id'],

            'id_produk'    => $produk->id_produk,
            'varian_id'    => null,
            'qty'          => 1,
            'harga_satuan' => $produk->harga,
            'harga_total'  => $produk->harga,
        ]);

        return redirect()
            ->route('dashboard.keranjang')
            ->with('success', 'Produk berhasil masuk ke keranjang!');
    }

    public function beliJasa($id)
    {
        $jasa  = Jasa::findOrFail($id);
        $owner = $this->keranjangOwner();

        Keranjang::create([
            'user_id'        => $owner['user_id'],
            'session_id'     => $owner['session_id'],

            'id_produk'      => null,
            'jasa_id'        => $jasa->id,
            'variasi_id'     => null,
            'bahan_isi_id'   => null,
            'bahan_cover_id' => null,
            'warna_id'       => null,
            'qty'            => 1,
            'harga_satuan'   => $jasa->harga,
            'harga_total'    => $jasa->harga,
        ]);

        return redirect()
            ->route('dashboard.keranjang')
            ->with('success', 'Jasa berhasil masuk ke keranjang!');
    }
}
