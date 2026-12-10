<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            if (!Schema::hasColumn('tb_transaksi', 'kode_transaksi')) {
                $table->string('kode_transaksi')->nullable()->after('id_transaksi');
            }
            if (!Schema::hasColumn('tb_transaksi', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('kode_transaksi');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('tb_transaksi', 'seminar_id')) {
                $table->unsignedBigInteger('seminar_id')->nullable()->after('user_id');
                $table->foreign('seminar_id')->references('id')->on('seminars_models')->onDelete('cascade');
            }
            if (!Schema::hasColumn('tb_transaksi', 'nama_pembeli')) {
                $table->string('nama_pembeli')->nullable()->after('seminar_id');
            }
            if (!Schema::hasColumn('tb_transaksi', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->default('Transfer Bank')->after('total_harga');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['seminar_id']);
            $table->dropColumn(['kode_transaksi', 'user_id', 'seminar_id', 'nama_pembeli', 'metode_pembayaran']);
        });
    }
};
