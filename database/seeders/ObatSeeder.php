<?php

namespace Database\Seeders;

use App\Models\obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_obat' => 'Paracetamol',
                'kategori' => 'Obat demam',
                'jumlah_stok' => 50,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2026-12-31',
            ],
            [
                'nama_obat' => 'Antasida',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2026-12-31',
            ],
            [
                'nama_obat' => 'Plester Luka',
                'kategori' => 'perlengkapan P3K',
                'jumlah_stok' => 100,
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => '2026-12-31',
            ],
        ];

        foreach ($data as $obatData) {
            obat::updateOrCreate(
                ['nama_obat' => $obatData['nama_obat']],
                $obatData
            );
        }
    }
}