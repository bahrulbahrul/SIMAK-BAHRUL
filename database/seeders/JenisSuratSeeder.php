<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kelurahan;

class JenisSuratSeeder extends Seeder
{
    public function run()
    {
        // =================================================================
        // DAFTAR NILAI JENIS SURAT (Edit di sini jika ada revisi)
        // Konversi: 5->100, 4->80, 3->60, 2->40 (Default)
        // =================================================================
        $daftarNilai = [
            // Poin 5 (Sangat Tinggi)
            'Surat Keterangan Kematian'             => 100,
               
            // Poin 4 (Tinggi)
            'Surat Keterangan Ahli Waris'           => 60, 
            
            // Poin 3 (Sedang)
            'Surat Keterangan Domisili Usaha'       => 60, 
            'Surat Keterangan Belum Menikah'        => 40,

            // Poin 2 (Default / Rendah)
            'Surat Keterangan Tidak Memiliki Rumah' => 40,
        ];

        // Nilai Default untuk surat yang tidak terdaftar di atas
        $nilaiDefault = 40; 

        // =================================================================

        $kelurahans = Kelurahan::all();

        // Daftar lengkap semua kemungkinan surat di sistem (dari PelayananController)
        $semuaJenisSurat = [
            'Surat Keterangan Kematian',
            'Surat Keterangan Ahli Waris',
            'Surat Keterangan Domisili Usaha',
            'Surat Keterangan Belum Menikah',
            'Surat Keterangan Tidak Memiliki Rumah',
        ];

        foreach ($kelurahans as $kel) {
            // Hapus data lama biar bersih
            DB::table('jenis_surat_settings')->where('id_kelurahan', $kel->id_kelurahan)->delete();

            foreach ($semuaJenisSurat as $jenis) {
                // Ambil nilai dari array $daftarNilai, jika tidak ada pakai $nilaiDefault
                $nilai = $daftarNilai[$jenis] ?? $nilaiDefault;

                DB::table('jenis_surat_settings')->insert([
                    'id_kelurahan' => $kel->id_kelurahan,
                    'jenis_surat'  => $jenis,
                    'nilai'        => $nilai,
                    'created_at'   => now(), 
                    'updated_at'   => now()
                ]);
            }
        }
    }
}