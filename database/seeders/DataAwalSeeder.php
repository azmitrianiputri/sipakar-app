<?php

namespace Database\Seeders;

use App\Models\KategoriKarya;
use App\Models\KategoriPrestasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DataAwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@upi.edu'],
            [
                'name' => 'Admin Prodi Pilkom',
                'username' => 'adminprodi',
                'no_telepon' => '081200000001',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'aktif' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'verifikator@upi.edu'],
            [
                'name' => 'Verifikator Prodi',
                'username' => 'verifikator',
                'no_telepon' => '081200000002',
                'password' => Hash::make('password123'),
                'role' => 'verifikator',
                'aktif' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'azmi@upi.edu'],
            [
                'name' => 'Azmi Triani Putri',
                'username' => 'azmitriani',
                'no_telepon' => '081200000003',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
                'nim' => '2506473',
                'angkatan' => '2025',
                'aktif' => true,
            ]
        );

        KategoriPrestasi::firstOrCreate(
            ['nama' => 'Kompetisi Akademik'],
            ['deskripsi' => 'Lomba bidang keilmuan dan teknologi informasi']
        );
        KategoriPrestasi::firstOrCreate(
            ['nama' => 'Kompetisi Non-Akademik'],
            ['deskripsi' => 'Lomba minat, bakat, seni, dan olahraga']
        );

        KategoriKarya::firstOrCreate(
            ['nama' => 'Aplikasi Web & Mobile'],
            ['deskripsi' => 'Perangkat lunak berbasis web maupun mobile']
        );
        KategoriKarya::firstOrCreate(
            ['nama' => 'UI/UX & Desain'],
            ['deskripsi' => 'Prototipe antarmuka dan desain produk digital']
        );
        KategoriKarya::firstOrCreate(
            ['nama' => 'Karya Tulis & Publikasi'],
            ['deskripsi' => 'Artikel ilmiah, makalah, dan dokumentasi riset']
        );
    }
}
