<?php

namespace Database\Seeders;

use App\Models\siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'Pria',
                'nomor_telepon' => '081234567890',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 2',
                'jenis_kelamin' => 'Pria',
                'nomor_telepon' => '081234567891',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'Wanita',
                'nomor_telepon' => '081234567892',
            ],
        ];

        foreach ($data as $siswaData) {
            siswa::updateOrCreate(
                ['nomor_telepon' => $siswaData['nomor_telepon']],
                $siswaData
            );
        }
    }
}