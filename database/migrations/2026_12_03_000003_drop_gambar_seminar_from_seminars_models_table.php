<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seminars_models', function (Blueprint $table) {
            if (Schema::hasColumn('seminars_models', 'gambar_seminar')) {
                $table->dropColumn('gambar_seminar');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seminars_models', function (Blueprint $table) {
            if (!Schema::hasColumn('seminars_models', 'gambar_seminar')) {
                $table->string('gambar_seminar')->nullable()->after('id');
            }
        });
    }
};
