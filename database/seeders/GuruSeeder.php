<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run()
    {
        $gurus = [
            [
                'nip' => '196512101991031001',
                'nama' => 'Dr. Surya Adi, M.Pd',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Merdeka No. 123',
                'no_telp' => '081234567890'
            ],
            [
                'nip' => '197003151995122001', 
                'nama' => 'Diana Sari, S.Pd',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Cendrawasih No. 45',
                'no_telp' => '081298765432'
            ],
            // Tambahkan data guru lainnya...
        ];

        foreach ($gurus as $guru) {
            Guru::create($guru);
        }
    }
}