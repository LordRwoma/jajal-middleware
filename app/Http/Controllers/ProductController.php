<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\VarianProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ============================
    // INDEX (List Produk)
    // ============================
    public function index()
    {
        $produk = Produk::with('varian')->get();
        return view('admin.kelolaproduk', compact('produk'));
    }

    // ============================
    // CREATE (Form tambah produk)
    // ============================
    public function create()
    {
        return view('produk.create');
    }

    // ============================
    // STORE (Simpan produk)
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
            'tersedia'    => 'nullable|in:0,1',

        // validasi varian
            'varian_nama'    => 'required|array|min:1',
            'varian_harga'   => 'required|array|min:1',
            'varian_harga.*' => 'numeric',
        ]);

        // FILTER VARIAN KOSONG
            $validVarian = [];

            if ($request->varian_nama) {
                foreach ($request->varian_nama as $i => $nama) {

                    $harga = $request->varian_harga[$i] ?? null;

                    // anggap varian valid jika minimal harga terisi angka
                    if ($harga !== null && $harga !== '') {
                        $validVarian[] = [
                            'nama'  => $nama,
                            'harga' => $harga
                        ];
                    }
                }
            }

            // Jika tidak ada varian valid → tolak
            if (count($validVarian) < 1) {
                return back()->withErrors(['varian' => 'Minimal 1 varian harus ditambahkan.'])->withInput();
            }

        // Simpan gambar
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        // Simpan produk
        $produk = Produk::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'gambar' => $gambarPath,
            'tersedia' => $request->tersedia ? 1 : 0,
        ]);

        // Simpan varian
        if ($request->varian_nama) {
            foreach ($request->varian_nama as $i => $nama) {
                VarianProduk::create([
                    'produk_id' => $produk->id_produk,
                    'nama_varian' => $nama,
                    'harga' => $request->varian_harga[$i] ?? 0,
                ]);
            }
        }

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    // ============================
    // EDIT
    // ============================
    public function edit($id)
    {
        $produk = Produk::with('varian')->findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    // ============================
    // UPDATE
    // ============================
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'nullable|string',
            'gambar' => 'nullable|image|max:2048',
            'tersedia'    => 'boolean',

        // --- VALIDASI VARIAN ---
            'varian_nama'   => 'required|array|min:1',   // minimal 1 varian
            'varian_harga'  => 'required|array|min:1',   // harga minimal 1 juga
            'varian_harga.*'=> 'numeric',                // harga harus angka
        ]);

        // FILTER VARIAN KOSONG
        $validVarian = [];

        if ($request->varian_nama) {
            foreach ($request->varian_nama as $i => $nama) {

                $harga = $request->varian_harga[$i] ?? null;

                // anggap varian valid jika minimal harga terisi angka
                if ($harga !== null && $harga !== '') {
                    $validVarian[] = [
                        'nama'  => $nama,
                        'harga' => $harga
                    ];
                }
            }
        }

        // Jika tidak ada varian valid → tolak
        if (count($validVarian) < 1) {
            return back()->withErrors(['varian' => 'Minimal 1 varian harus ditambahkan.'])->withInput();
        }

        // Jika upload gambar baru
        if ($request->hasFile('gambar')) {
            // hapus gambar lama
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $produk->gambar = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'tersedia' => $request->tersedia ? 1 : 0,
        ]);

        // Update varian
        VarianProduk::where('produk_id', $produk->id_produk)->delete();

                if ($request->varian_nama) {
            foreach ($request->varian_nama as $i => $nama) {

                // AMANKAN HARGA
                $harga = $request->varian_harga[$i] ?? 0;
                $harga = preg_replace('/[^0-9.]/', '', $harga);
                if ($harga === '') $harga = 0;

                VarianProduk::create([
                    'produk_id'    => $produk->id_produk,
                    'nama_varian'  => $nama,
                    'harga'        => $harga,
                ]);
            }
        }


        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
    }

    // ============================
    // DELETE
    // ============================
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        // Hapus file gambar
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        // Hapus varian
        VarianProduk::where('produk_id', $produk->id_produk)->delete();

        // Hapus produk
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }

    public function toggle($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->tersedia = !$produk->tersedia;
        $produk->save();

        return back();
    }

}
