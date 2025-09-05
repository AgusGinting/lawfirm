<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        // DB::table('artikel')->truncate();
        DB::table('artikel')->insert([
            [
                'judul' => 'Demo Mahasiswa di Jakarta Tolak RUU Kontroversial',
                'konten' => 'Ribuan mahasiswa dari berbagai universitas turun ke jalan menolak rancangan undang-undang yang dinilai merugikan rakyat. Aksi berlangsung ricuh setelah massa berusaha mendekati gedung DPR.',
                'tanggal' => '2025-08-27',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sidang DPR Ricuh Saat Bahas Anggaran 2026',
                'konten' => 'Suasana sidang paripurna DPR mendadak memanas ketika beberapa anggota saling bersahutan terkait pembahasan anggaran 2026. Potongan video kericuhan ini viral di media sosial.',
                'tanggal' => '2025-08-25',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Demo Buruh di Depan DPR Tuntut Kenaikan Upah',
                'konten' => 'Puluhan ribu buruh menggelar aksi di depan gedung DPR menuntut kenaikan upah minimum serta revisi undang-undang ketenagakerjaan. Aksi ini sempat menutup jalan utama selama beberapa jam.',
                'tanggal' => '2025-08-20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
