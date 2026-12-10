<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         //menambahkan data ke tabel tb_transaksi langsung ke seeder (data dummy)
        DB::table('tb_transaksi')->insert([
            [
                'jumlah_tiket' => 2,
                'total_harga' => 100000,
                'status_transaksi' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jumlah_tiket' => 1,
                'total_harga' => 50000,
                'status_transaksi' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
