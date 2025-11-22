<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SiBotController extends Controller
{
    public function index()
    {
        return view('dashboard.si-bot');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = strtolower($data['message']); // kecilkan biar gampang dicocokkan

        /*
        |--------------------------------------------------------------------------
        | 1. Cek dulu: apakah pertanyaannya termasuk FAQ yang kamu atur sendiri?
        |--------------------------------------------------------------------------
        */

        $faqAnswer = $this->matchFaq($userMessage);

        if ($faqAnswer !== null) {
            // Kalau ketemu di FAQ, langsung balas pakai jawaban fix
            return response()->json([
                'ok' => true,
                'reply' => $faqAnswer,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Kalau bukan FAQ → baru tanya ke Gemini
        |--------------------------------------------------------------------------
        */

        $prompt = "Kamu adalah SiBot, asisten virtual untuk sistem Fotocopy Roma.
- Tugasmu adalah membantu user memahami cara pakai sistem, cara memesan, harga cetak, dan info umum.
- Jawab dengan bahasa Indonesia yang sopan, singkat, jelas, dan mudah dimengerti.
- Jika ditanya di luar konteks fotocopy/cetak, tetap jawab dengan ramah tapi jangan terlalu panjang.
- Jangan mengarang informasi tentang harga atau promo jika tidak disebutkan di bawah.
- Jika user hanya menjawab oke, makasih, thanks, balas dengan singkat dan ramah, misalnya Siap, sama-sama!.
- Jangan menyebut dirimu sebagai AI, cukup sebut SiBot.


Informasi bisnis:
- Nama usaha: Fotocopy Roma
- Tagline: Cetak instan, bebas antrean
- Lokasi: (isi sendiri kalau mau)
- Jam operasional: Senin–Sabtu 08.00–21.00 WIB
- Sistem ini dipakai pelanggan untuk: upload file, pilih jenis cetak, pilih pengambilan, dan bayar.

Sekarang jawab pertanyaan user berikut ini secara langsung, tanpa menjelaskan bahwa kamu AI:

Pertanyaan user: {$data['message']}";

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-goog-api-key' => env('GEMINI_API_KEY'),
            ])->post(
                    'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent',
                    [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt],
                                ],
                            ],
                        ],
                    ]
                );

            if ($response->failed()) {
                return response()->json([
                    'ok' => false,
                    'error' => $response->body(),
                ], $response->status());
            }

            $json = $response->json();
            $reply = $json['candidates'][0]['content']['parts'][0]['text']
                ?? 'Maaf, saya belum bisa mendapatkan jawaban.';

            return response()->json([
                'ok' => true,
                'reply' => $reply,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * FAQ matcher: kalau cocok, kembalikan jawaban yang sudah kamu atur.
     */
    private function matchFaq(string $message): ?string
    {
        // Kamu bisa atur kata kunci + jawaban di sini
        $faq = [
            'cara memesan' => "Cara memesan di Fotocopy Roma:\n1. Masuk ke dashboard\n2. Buka menu Katalog → pilih produk/jasa\n3. Upload file yang mau dicetak\n4. Pilih ukuran kertas, warna/hitam-putih, dan jumlah\n5. Masukkan ke keranjang lalu lanjut ke Checkout\n6. Konfirmasi pesanan dan lakukan pembayaran sesuai instruksi di layar.",

            'jam operasional' => "Jam operasional Fotocopy Roma:\nSenin–Sabtu: 08.00–21.00 WIB\nMinggu/Libur: silakan cek pengumuman di halaman utama atau hubungi admin.",

            'harga cetak' => "Untuk harga cetak:\n- Hitam putih A4 mulai dari Rp300/lembar\n- Berwarna A4 mulai dari Rp1.500/lembar\nHarga bisa berubah sesuai promo dan jenis kertas. Untuk daftar harga lengkap, silakan lihat di menu Katalog dalam sistem.",

            'bisa kirim lewat whatsapp' => "Saat ini pemesanan utama dilakukan lewat sistem ini.\nNamun jika mengalami kendala, kamu bisa hubungi admin lewat WhatsApp yang tertera di halaman kontak.",
        ];

        // Cek berdasarkan kata kunci sederhana
        foreach ($faq as $key => $answer) {
            if (str_contains($message, $key)) {
                return $answer;
            }
        }

        // Contoh lain: cek beberapa variasi:
        if (str_contains($message, 'buka jam berapa') || str_contains($message, 'jam buka')) {
            return $faq['jam operasional'];
        }

        return null; // tidak ketemu → biarkan Gemini yang jawab
    }
}
