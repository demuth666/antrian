<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas instansi
    |--------------------------------------------------------------------------
    |
    | Teks bertanda [kurung siku] pada desain dipusatkan di sini agar mudah
    | diganti tanpa menyunting banyak view.
    |
    */

    'instansi' => [
        'nama' => env('LAYANAN_NAMA_INSTANSI', '[nama instansi]'),
        'alamat' => env('LAYANAN_ALAMAT', '[alamat instansi]'),
        'telepon' => env('LAYANAN_TELEPON', '[nomor telepon]'),
        'whatsapp' => env('LAYANAN_WHATSAPP', '[nomor whatsapp]'),
        'whatsapp_pesan' => env('LAYANAN_WHATSAPP_PESAN'),
        'email' => env('LAYANAN_EMAIL', '[email instansi]'),
        'jam' => env('LAYANAN_JAM', '[jam layanan]'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pilihan jenis disabilitas
    |--------------------------------------------------------------------------
    |
    | Nilai ini disimpan pada kolom pendaftars.jenis_disabilitas. Hanya
    | ditampilkan kepada petugas yang berwenang.
    |
    */

    'jenis_disabilitas' => [
        'fisik' => 'Disabilitas fisik',
        'netra' => 'Disabilitas netra',
        'rungu_wicara' => 'Disabilitas rungu / wicara',
        'intelektual' => 'Disabilitas intelektual',
        'mental' => 'Disabilitas mental',
        'ganda' => 'Disabilitas ganda',
    ],

    /*
    |--------------------------------------------------------------------------
    | Jadwal slot antrian
    |--------------------------------------------------------------------------
    |
    | Setiap nomor antrian mendapat slot layanan 30 menit. Satu slot dapat
    | menampung satu antrian untuk setiap loket aktif yang melayani layanan
    | tersebut.
    |
    */

    'antrian' => [
        'jam_mulai' => env('LAYANAN_ANTRIAN_JAM_MULAI', '08:00'),
        'durasi_slot_menit' => (int) env('LAYANAN_ANTRIAN_DURASI_SLOT_MENIT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Akun admin awal
    |--------------------------------------------------------------------------
    |
    | Dipakai seeder. Jangan mengisi password langsung di kode.
    |
    */

    'admin' => [
        'nama' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
