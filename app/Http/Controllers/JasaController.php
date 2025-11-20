<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jasa;
use App\Models\JasaVariasi;
use Illuminate\Support\Facades\Storage;

class JasaController extends Controller
{
    /**
     * Tampilkan seluruh jasa.
     */
    public function index()
    {
        $jasa = Jasa::with(['variasi', 'bahan'])->get();
        return view('admin.kelolajasa', compact('jasa'));
    }


    /**
     * Update jasa (EDIT)
     */
    public function update(Request $request, $id)
    {
        $jasa = Jasa::findOrFail($id);

        $request->validate([
            'nama'           => 'required|string',
            'deskripsi'      => 'required|string',
            'gambar'         => 'nullable|image|max:2048',
            'variasi_nama'   => 'array',
            'variasi_harga'  => 'array',
            'variasi_harga.*'=> 'numeric'
        ]);

        // Update data dasar jasa
        $jasa->nama       = $request->nama;
        $jasa->deskripsi  = $request->deskripsi;

        // Gambar baru?
        if ($request->hasFile('gambar')) {

            if ($jasa->gambar && Storage::disk('public')->exists($jasa->gambar)) {
                Storage::disk('public')->delete($jasa->gambar);
            }

            $jasa->gambar = $request->file('gambar')->store('jasa', 'public');
        }

        $jasa->save();


        // =======================
        // UPDATE VARIASI JASA
        // =======================

        // Hapus variasi lama
        JasaVariasi::where('jasa_id', $jasa->id)->delete();

        // Buat ulang variasi baru
        if ($request->variasi_nama) {
            foreach ($request->variasi_nama as $i => $nama) {

                $harga = $request->variasi_harga[$i] ?? 0;

                if ($nama !== null && $nama !== "") {
                    JasaVariasi::create([
                        'jasa_id'       => $jasa->id,
                        'nama_variasi'  => $nama,
                        'harga'         => $harga
                    ]);
                }
            }
        }

        return redirect()
            ->back()
            ->with('success', 'Jasa berhasil diperbarui!');
    }


    /**
     * Toggle tersedia (ON/OFF)
     */
    public function toggleTersedia($id)
    {
        $jasa = Jasa::findOrFail($id);

        $jasa->tersedia = !$jasa->tersedia;
        $jasa->save();

        return redirect()->back();
    }
}
