<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // untuk membuat tabel seminars_models
        Schema::create('seminars_models', function (Blueprint $table) {
            $table->id();
            $table->string('judul_seminar');
            $table->string('tema_seminar');
            $table->unsignedBigInteger('kategori_id'); // foreign key untuk menghubungkan dengan tabel kategori
            $table->text('deskripsi_seminar');
            $table->text('pembicara_seminar');
            $table->text('benefit_seminar');
            $table->string('penyelenggara');
            $table->string('format_acara');
            $table->string('lokasi_pelaksanaan');
            $table->date('terakhir_daftar');
            $table->date('waktu_pelaksanaan');
            $table->time('jam_pelaksanaan');
            $table->integer('harga_tiket', );
            $table->integer('sisa_tiket');
            $table->timestamps();

            // Menambahkan foreign key constraint untuk kategori_id
            $table->foreign('kategori_id')->references('id')->on('kategori')->onDelete('cascade'); //onDelete('cascade') digunakan untuk menghapus data seminar jika kategori terkait dihapus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seminars_models');
    }
};