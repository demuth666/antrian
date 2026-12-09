<?php

return [

    'toggle' => [
        'label' => 'Panduan suara',
        'short' => 'Suara',
        'enable' => 'Aktifkan panduan suara langkah demi langkah (Alt+Shift+S)',
        'disable' => 'Matikan panduan suara (Alt+Shift+S)',
    ],

    'controls' => [
        'bar_aria' => 'Kontrol panduan suara',
        'play' => 'Putar',
        'pause' => 'Jeda',
        'resume' => 'Lanjutkan',
        'stop' => 'Berhenti',
        'close' => 'Tutup panduan suara',
        'prev' => 'Langkah sebelumnya',
        'next' => 'Langkah berikutnya',
        'listen' => 'Dengarkan',
        'listening' => 'Berhenti',
        'speed_normal' => 'Kecepatan normal',
        'speed_slow' => 'Kecepatan lambat',
        'speed_short_normal' => '1x',
        'speed_short_slow' => '0,8x',
        'speed_toggle_aria' => 'Ubah kecepatan suara antara normal dan lambat',
        'step_counter' => 'Langkah :current dari :total',
        'ready' => 'Panduan suara siap. Tekan Putar untuk mendengarkan langkah di halaman ini.',
        'mode_enabled' => 'Panduan suara aktif.',
        'unsupported' => 'Peramban ini belum mendukung fitur suara.',
        'field_prefix' => 'Kolom',
        'required' => 'wajib diisi',
    ],

    'home' => [
        'listen_page' => 'Dengarkan panduan halaman',
        'listen_steps' => 'Dengarkan 3 langkah pendaftaran',
        'steps' => [
            'intro' => [
                'title' => 'Pengantar SAPANTREN',
                'text' => 'Selamat datang di SAPANTREN, Sistem Antrean Prioritas Pelayanan bagi Kelompok Rentan di MPP Kabupaten Sumedang. Layanan ini menyediakan antrian prioritas tanpa perlu membuat akun, khusus untuk penyandang disabilitas, lansia, ibu hamil, dan warga rentan.',
            ],
            'step_1' => [
                'title' => 'Langkah 1: Daftar',
                'text' => 'Langkah pertama, daftar layanan prioritas. Tekan tombol Daftar online, lalu isi data diri dan pilih layanan yang dibutuhkan. Pengisian memerlukan waktu sekitar tiga menit, dan boleh dibantu oleh keluarga atau pendamping.',
            ],
            'step_2' => [
                'title' => 'Langkah 2: Pilih bantuan',
                'text' => 'Langkah kedua, pilih bantuan di lokasi. Anda dapat memilih bantuan yang diperlukan, seperti kursi roda, juru bahasa isyarat, atau petugas pendamping, agar petugas menyiapkannya sebelum Anda datang.',
            ],
            'step_3' => [
                'title' => 'Langkah 3: Datang dan tunjukkan tiket',
                'text' => 'Langkah ketiga, datang sesuai giliran. Simpan nomor antrian atau unduh tiket setelah mendaftar. Saat nomor hampir dipanggil, datang ke loket prioritas, bawa KTP, lalu tunjukkan nomor atau kode QR kepada petugas.',
            ],
        ],
    ],

    'register' => [
        'listen_all' => 'Dengarkan semua langkah formulir',
        'listen_step' => 'Dengarkan langkah :number',
        'steps' => [
            'category' => [
                'title' => 'Bagian 1: Kategori Anda',
                'text' => 'Bagian satu, kategori Anda. Pilih kategori yang sesuai, yaitu penyandang disabilitas, lansia, ibu hamil, atau rentan lainnya. Jika memilih rentan lainnya, silakan isi keterangan kondisi rentan secara jelas pada kolom di bawahnya.',
            ],
            'identity' => [
                'title' => 'Bagian 2: Data diri',
                'text' => 'Bagian dua, data diri sesuai KTP. Isi nama lengkap, nomor induk kependudukan sebanyak enam belas angka, nomor HP aktif untuk kabar giliran, tanggal lahir, jenis kelamin, serta alamat tempat tinggal lengkap.',
            ],
            'service' => [
                'title' => 'Bagian 3: Pilih layanan',
                'text' => 'Bagian tiga, layanan. Buka daftar pilihan jenis layanan, lalu pilih layanan Mal Pelayanan Publik yang ingin Anda urus hari ini.',
            ],
            'assistance' => [
                'title' => 'Bagian 4: Bantuan di lokasi',
                'text' => 'Bagian empat, bantuan di lokasi. Bagian ini boleh dikosongkan. Centang bantuan yang Anda perlukan saat datang, dan isi nama pendamping jika datang bersama pendamping. Setelah semua terisi, tekan tombol Daftar dan ambil nomor antrian di bagian bawah.',
            ],
        ],
    ],

    'check_queue' => [
        'listen_guide' => 'Dengarkan cara cek antrian',
        'steps' => [
            'intro' => [
                'title' => 'Cara cek tiket antrian',
                'text' => 'Halaman cek antrian digunakan untuk membuka kembali tiket antrian Anda yang masih aktif hari ini, tanpa perlu membuat akun.',
            ],
            'nik' => [
                'title' => 'Langkah 1: Masukkan NIK',
                'text' => 'Langkah pertama, masukkan enam belas angka NIK yang Anda gunakan saat mendaftar.',
            ],
            'phone' => [
                'title' => 'Langkah 2: Masukkan nomor HP',
                'text' => 'Langkah kedua, masukkan nomor HP yang Anda daftarkan, lalu tekan tombol Cek antrian saya untuk melihat nomor dan status tiket Anda.',
            ],
        ],
    ],

    'ticket' => [
        'listen_ticket' => 'Dengarkan info dan langkah tiket',
        'status_changed_prefix' => 'Pembaruan status antrian.',
        'summary_template' => 'Tiket antrian prioritas Anda. Nomor antrian :number. Atas nama :name. Layanan :service. Tanggal :date. Waktu layanan :time. Status saat ini :status. :remaining :message',
        'steps' => [
            'summary' => [
                'title' => 'Informasi tiket Anda',
                'text' => 'Berikut informasi tiket antrian prioritas Anda.',
            ],
            'save' => [
                'title' => 'Langkah berikutnya',
                'text' => 'Simpan halaman ini atau tekan tombol Unduh tiket di bagian atas agar nomor antrian tidak hilang. Halaman ini diperbarui otomatis setiap lima detik. Saat nomor Anda dipanggil, silakan menuju loket prioritas dan tunjukkan nomor atau kode QR kepada petugas.',
            ],
        ],
    ],

    'login' => [
        'listen_guide' => 'Dengarkan penjelasan halaman ini',
        'steps' => [
            'intro' => [
                'title' => 'Halaman masuk petugas',
                'text' => 'Halaman ini khusus untuk petugas dan admin SAPANTREN. Jika Anda warga yang ingin mendaftar antrian prioritas, Anda tidak perlu masuk atau membuat akun. Silakan kembali ke Beranda lalu pilih Daftar online.',
            ],
        ],
    ],

];
