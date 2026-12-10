<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeminarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   DB::table('kategori')->insert([
            [
                'nama_kategori' => 'Teknologi',
                'deskripsi_kategori' => 'Kategori untuk seminar yang membahas perkembangan terbaru dalam dunia teknologi, termasuk kecerdasan buatan, blockchain, dan Internet of Things.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kategori' => 'Kewirausahaan',
                'deskripsi_kategori' => 'Kategori untuk seminar yang memberikan panduan praktis untuk memulai dan mengembangkan bisnis, termasuk strategi pemasaran dan manajemen keuangan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        // menambahkan data ke tabel seminars_models langsung ke seeder (data dummy)
        DB::table('seminars_models')->insert([
            [
                'judul_seminar' => 'Seminar Teknologi Terkini',
                'tema_seminar' => 'Inovasi dan Tren Teknologi',
                'deskripsi_seminar' => 'Seminar ini membahas perkembangan terbaru dalam dunia teknologi, termasuk kecerdasan buatan, blockchain, dan Internet of Things.',
                'kategori_id' => 1,
                'pembicara_seminar' => 'Dr. John Doe',
                'benefit_seminar' => 'Peserta akan mendapatkan wawasan mendalam tentang tren teknologi terkini dan peluang karir di bidang teknologi.',
                'penyelenggara' => 'Himpunan Mahasiswa Teknologi Informasi',
                'format_acara' => 'Offline',
                'lokasi_pelaksanaan' => 'Auditorium Universitas ABC',
                'terakhir_daftar' => '2024-12-15',
                'waktu_pelaksanaan' => '2024-12-20',
                'jam_pelaksanaan' => '09:00:00',
                'harga_tiket' => 50000,
                'sisa_tiket' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul_seminar' => 'Seminar Kewirausahaan',
                'tema_seminar' => 'Membangun Bisnis Sukses',
                'deskripsi_seminar' => 'Seminar ini memberikan panduan praktis untuk memulai dan mengembangkan bisnis, termasuk strategi pemasaran dan manajemen keuangan.',
                'kategori_id' => 2,
                'pembicara_seminar' => 'Jane Smith',
                'benefit_seminar' => 'Peserta akan belajar dari pengusaha sukses dan mendapatkan tips berharga untuk memulai bisnis mereka sendiri.',
                'penyelenggara' => 'Komunitas Wirausaha Muda',
                'format_acara' => 'Hybrid',
                'lokasi_pelaksanaan' => 'Ruang Seminar Gedung Bisnis XYZ / Zoom',
                'terakhir_daftar' => '2024-11-30',
                'waktu_pelaksanaan' => '2024-12-05',
                'jam_pelaksanaan' => '13:00:00',
                'harga_tiket' => 75000,
                'sisa_tiket' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}