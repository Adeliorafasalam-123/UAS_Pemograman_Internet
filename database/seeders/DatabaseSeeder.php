<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\kategoriModel;
use App\Models\seminarModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin default
        User::firstOrCreate(
            ['email' => 'admin@seminar.com'],
            [
                'name' => 'Admin Event',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Akun User default
        User::firstOrCreate(
            ['email' => 'user@seminar.com'],
            [
                'name' => 'Budi Santoso',
                'role' => 'user',
                'password' => Hash::make('user123'),
            ]
        );

        // Pastikan kategori dasar tersedia
        $katTeknologi = kategoriModel::firstOrCreate(
            ['nama_kategori' => 'Teknologi'],
            ['deskripsi_kategori' => 'Seminar dan workshop seputar teknologi, pemrograman, AI, dan pengembangan web.']
        );

        $katBisnis = kategoriModel::firstOrCreate(
            ['nama_kategori' => 'Kewirausahaan'],
            ['deskripsi_kategori' => 'Seminar dan workshop bisnis, digital marketing, dan manajemen keuangan.']
        );

        $katDesain = kategoriModel::firstOrCreate(
            ['nama_kategori' => 'Desain & Kreatif'],
            ['deskripsi_kategori' => 'Workshop UI/UX, desain grafis, dan konten kreatif.']
        );

        if (seminarModel::count() < 3) {
            seminarModel::firstOrCreate(
                ['judul_seminar' => 'Workshop Fullstack Web Laravel 12'],
                [
                    'tema_seminar' => 'Membangun Aplikasi Web Modern dari Nol',
                    'kategori_id' => $katTeknologi->id,
                    'deskripsi_seminar' => 'Belajar langsung membuat aplikasi web lengkap dengan Laravel 12, Bootstrap 5, dan MySQL bersama praktisi industri.',
                    'pembicara_seminar' => 'Andi Pratama, S.Kom',
                    'benefit_seminar' => 'E-Sertifikat, Source Code Project, Modul PDF, Konsultasi',
                    'penyelenggara' => 'Komunitas Laravel Indonesia',
                    'format_acara' => 'Online',
                    'lokasi_pelaksanaan' => 'Zoom Meeting',
                    'terakhir_daftar' => '2026-12-20',
                    'waktu_pelaksanaan' => '2026-12-22',
                    'jam_pelaksanaan' => '09:00:00',
                    'harga_tiket' => 75000,
                    'sisa_tiket' => 50,
                ]
            );

            seminarModel::firstOrCreate(
                ['judul_seminar' => 'Seminar Digital Marketing untuk UMKM'],
                [
                    'tema_seminar' => 'Strategi Naikkan Omzet di Era Digital',
                    'kategori_id' => $katBisnis->id,
                    'deskripsi_seminar' => 'Pelajari teknik promosi efektif di media sosial, konten viral, dan optimasi iklan untuk bisnis UMKM.',
                    'pembicara_seminar' => 'Rina Kartika, M.M',
                    'benefit_seminar' => 'Sertifikat, Snack, Template Content Plan, Networking',
                    'penyelenggara' => 'Himpunan Pengusaha Muda',
                    'format_acara' => 'Offline',
                    'lokasi_pelaksanaan' => 'Auditorium Kampus Utama Lt. 3',
                    'terakhir_daftar' => '2026-12-23',
                    'waktu_pelaksanaan' => '2026-12-25',
                    'jam_pelaksanaan' => '13:00:00',
                    'harga_tiket' => 50000,
                    'sisa_tiket' => 40,
                ]
            );

            seminarModel::firstOrCreate(
                ['judul_seminar' => 'Workshop UI/UX Design dengan Figma'],
                [
                    'tema_seminar' => 'Merancang Antarmuka Aplikasi yang Ramah Pengguna',
                    'kategori_id' => $katDesain->id,
                    'deskripsi_seminar' => 'Praktik langsung membuat wireframe, design system, dan prototipe interaktif aplikasi mobile menggunakan Figma.',
                    'pembicara_seminar' => 'Dimas Nugroho',
                    'benefit_seminar' => 'E-Sertifikat, File Figma, Rekaman Kelas, Portofolio',
                    'penyelenggara' => 'Design Lab Nusantara',
                    'format_acara' => 'Hybrid',
                    'lokasi_pelaksanaan' => 'Lab Multimedia & Google Meet',
                    'terakhir_daftar' => '2026-12-26',
                    'waktu_pelaksanaan' => '2026-12-28',
                    'jam_pelaksanaan' => '10:00:00',
                    'harga_tiket' => 100000,
                    'sisa_tiket' => 30,
                ]
            );
        }
    }
}
