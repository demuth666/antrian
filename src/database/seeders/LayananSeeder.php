<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            ['nama' => 'Akta Kelahiran', 'prefix' => 'A'],
            ['nama' => 'Akta Kematian', 'prefix' => 'B'],
            ['nama' => 'Akta Perkawinan', 'prefix' => 'C'],
            ['nama' => 'Akta Perceraian', 'prefix' => 'D'],
            ['nama' => 'Identitas Kependudukan Digital (IKD)', 'prefix' => 'E'],
            ['nama' => 'Kartu Identitas Anak (KIA)', 'prefix' => 'F'],
            ['nama' => 'Kartu Keluarga (KK)', 'prefix' => 'G'],
            ['nama' => 'KTP Elektronik (KTP-el)', 'prefix' => 'H'],
            ['nama' => 'Pencatatan Pengakuan dan Pengesahan Anak', 'prefix' => 'I'],
            ['nama' => 'Pelayanan Pindah Datang Penduduk', 'prefix' => 'J'],
            ['nama' => 'Penerbitan Biodata Penduduk', 'prefix' => 'K'],
            ['nama' => 'Perubahan Data Pencatatan Sipil', 'prefix' => 'L'],
        ];

        foreach ($layanans as $layanan) {
            Layanan::updateOrCreate(
                ['prefix' => $layanan['prefix']],
                ['nama' => $layanan['nama'], 'aktif' => true],
            );
        }
    }
}
