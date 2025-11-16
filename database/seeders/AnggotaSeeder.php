<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah email sudah ada
        if (!Anggota::where('email', 'yusrina@gmail.com')->exists()) {
            Anggota::create([
                'nama' => 'Yusrina',
                'email' => 'yusrina@gmail.com',
                'nim' => '1234567890',
                'jurusan' => 'Teknik Informatika',
                'no_hp' => '081234567890',
                'status' => 'aktif',
            ]);
        }

        // Data default lainnya
        if (!Anggota::where('email', 'anggota@simadewa.test')->exists()) {
            Anggota::create([
                'nama' => 'Admin Anggota',
                'email' => 'anggota@simadewa.test',
                'nim' => '1234567890',
                'jurusan' => 'Teknik Informatika',
                'no_hp' => '081234567890',
                'status' => 'aktif',
            ]);
        }
    }
}

