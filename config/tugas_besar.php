<?php

/**
 * Data halaman tugas besar, disalin PERSIS dari file Excel
 * 'Tugas_Besar_PBO_Laravel_37_Website_Baru.xlsx' (sheet 1 baris No. 10, sheet 2, dan sheet 3).
 */

return [

    'profil' => [
        'judul' => 'TUGAS BESAR PRAKTIKUM PBO × LARAVEL — PEMBAGIAN 37 WEBSITE BARU & MONITORING',
        'subjudul' => '37 Mahasiswa | 37 Studi Kasus Website Unik | 14 Materi PBO | Individual Project & GitHub Publishing',
        'kolom' => [
            ['No.', '10'],
            ['Kelompok Tema', 'GUSTAVE DEWANGGA'],
            ['Judul Aplikasi / Website', 'Sistem Manajemen Tambak & Budidaya Perikanan'],
            ['Fitur Utama Wajib', 'Kolam, benih ikan, kualitas air, jadwal pakan, estimasi panen, distribusi'],
            ['Rekomendasi Implementasi PBO (Abstract / Child / Interface)', 'AquaculturePond (Abstract) -> FreshwaterPond, BrackishPond; WaterQualityInterface'],
            ['Format Nama Repo GitHub', 'pbo-laravel-10-perikanan'],
            ['NIM / NPM', ''],
            ['Nama Mahasiswa', ''],
            ['Kelas', ''],
            ['Link Repository GitHub', ''],
            ['Link Video YouTube', ''],
            ['Materi Selesai (1-14)', 0],
            ['Status Project', 'Belum Mulai'],
            ['Catatan Dosen', ''],
        ],
    ],

    'pemetaan' => [
        'judul' => 'PEMETAAN 14 MATERI PRAKTIKUM PBO KE DALAM LARAVEL',
        'header' => ['Pertemuan', 'Materi Praktikum PBO', 'Implementasi pada Laravel', 'Target Pengerjaan & Bukti Commit GitHub', 'Standar Minimal Wajib'],
        'baris' => [
            [1, 'Pengenalan PBO dan Laravel', 'Instalasi, struktur project, konfigurasi .env & database', 'Project Laravel berjalan + commit awal ke repo GitHub', '1 Repository GitHub aktif'],
            [2, 'Class dan Object', 'Membuat class domain bisnis dan instansiasi objek di Service/Controller', 'Source code class buatan sendiri di app/Services atau app/Domain', 'Minimal 5 class buatan sendiri'],
            [3, 'Property dan Method', 'Atribut dan fungsi perilaku bisnis dalam class', 'Class dilengkapi atribut dan method relevan sesuai studi kasus', 'Property & method fungsional'],
            [4, 'Constructor dan Destructor', 'Inisialisasi state objek (__construct) dan siklus hidup objek', 'Demonstrasi inisialisasi objek dengan parameter wajib', 'Minimal 1 class dengan constructor'],
            [5, 'Encapsulation', 'Pengaturan hak akses public, private, protected serta getter/setter', 'Pengamanan property internal agar tidak diubah sembarangan', 'Penggunaan private/protected tepat'],
            [6, 'Inheritance', 'Pewarisan sifat dari parent class ke child class (extends)', 'Parent class umum diturunkan ke minimal 2 child class spesifik', 'Minimal 1 parent & 2 child class'],
            [7, 'Polymorphism', 'Overriding method dan implementasi perilaku berbeda antar objek', 'Method dengan nama sama menghasilkan output/kalkulasi berbeda', 'Minimal 2 perilaku berbeda'],
            [8, 'Abstraction', 'Abstract class dan abstract method sebagai kerangka dasar', 'Abstract class tidak dapat diinstansiasi langsung, wajib di-extend', 'Minimal 1 abstract class'],
            [9, 'Interface', 'Kontrak perilaku antarkelas (implements)', 'Interface dipisahkan di folder app/Interfaces/ dan diimplementasikan', 'Minimal 1 interface'],
            [10, 'Static, Final, dan Trait', 'Penggunaan fitur lanjutan PBO PHP (helper static, final class/method, trait)', 'Trait untuk reusable behavior (misal log/format rupiah), static/final', 'Minimal 1 trait & 1 static/final'],
            [11, 'Exception Handling', 'Penanganan kesalahan proses bisnis dan validasi (try-catch, Custom Exception)', 'Custom Exception di app/Exceptions/ untuk error domain bisnis', 'Penanganan error terstruktur'],
            [12, 'Relasi Objek dan Database', 'Relasi antarkelas dan Eloquent ORM (hasMany, belongsTo, dll.)', 'Migration, seeder, dan model dengan relasi database berjalan', 'Min. 5 tabel & 3 relasi'],
            [13, 'MVC dan Integrasi Laravel', 'Pemisahan Model, View (Blade), Controller, Service, dan Routing', 'Seluruh fitur CRUD, autentikasi, role, pencarian & laporan terintegrasi', 'Min. 4 entitas CRUD + fitur pembeda'],
            [14, 'Integrasi dan Publikasi', 'Testing (Feature/Unit Test), Git commit bertahap, README, & Video YouTube', 'Repository final lengkap + README + screenshot + video demo 15-20 mnt', 'Siap demo & Live Challenge'],
        ],
    ],

    'penilaian' => [
        'judul' => 'SISTEM PENILAIAN & DISTRIBUSI 37 KELOMPOK TEMA',
        'header_nilai' => ['Komponen Penilaian', 'Bobot', 'Indikator Kelulusan'],
        'header_kelompok' => ['Kelompok Tema', 'Jumlah Website', 'Selesai'],
        'komponen' => [
            ['Penerapan materi PBO 1–14', 0.25, 'Seluruh konsep PBO diimplementasikan nyata sesuai studi kasus'],
            ['Kualitas desain dan struktur kode', 0.15, 'Pemisahan Service, Interface, Exception, clean code & PSR'],
            ['Fungsionalitas website', 0.2, 'Login, role, dashboard, min. 4 CRUD, validasi, filter, laporan & fitur unik'],
            ['Implementasi database dan relasi', 0.1, 'Minimal 5 tabel & 3 relasi Eloquent berjalan tanpa error'],
            ['GitHub dan riwayat commit', 0.1, 'Repo sesuai format, README lengkap, riwayat commit bertahap'],
            ['Video YouTube & penjelasan', 0.1, 'Durasi 15-20 menit, wajah terlihat (PiP), bedah kode jelas'],
            ['Live Challenge dosen', 0.1, 'Mampu memodifikasi kode dalam 15-30 menit & menjelaskan alasan'],
        ],
        'total_nilai' => ['TOTAL NILAI', 1, 'Standar kelulusan: seluruh checklist wajib terpenuhi'],
        'kelompok' => [
            ['Kelompok 1 – Kreatif, Media & Hiburan', 0, 0],
            ['Kelompok 2 – Kuliner, Agribisnis & Lingkungan', 0, 0],
            ['Kelompok 3 – Properti, Konstruksi & Otomotif', 0, 0],
            ['Kelompok 4 – Jasa, Gaya Hidup & Komunitas', 0, 0],
            ['Kelompok 5 – Olahraga, Kursus & Sosial', 0, 0],
            ['Kelompok 6 – Logistik, B2B & Utilitas', 0, 0],
        ],
        'total_kelompok' => ['Total Keseluruhan', 0, 0],
    ],
];
