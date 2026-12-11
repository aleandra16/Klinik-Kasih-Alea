<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('resep') && !Schema::hasColumn('resep', 'kunjungan_id')) {
            Schema::table('resep', function (Blueprint $table) {
                $table->foreignId('kunjungan_id')
                      ->nullable()
                      ->after('id')
                      ->constrained('kunjungan')
                      ->onDelete('cascade');
            });
        }

        if (Schema::hasTable('tindakan') && !Schema::hasColumn('tindakan', 'kunjungan_id')) {
            Schema::table('tindakan', function (Blueprint $table) {
                $table->foreignId('kunjungan_id')
                      ->nullable()
                      ->after('id')
                      ->constrained('kunjungan')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('resep', 'kunjungan_id')) {
            Schema::table('resep', function (Blueprint $table) {
                $table->dropForeign(['kunjungan_id']);
                $table->dropColumn('kunjungan_id');
            });
        }

        if (Schema::hasColumn('tindakan', 'kunjungan_id')) {
            Schema::table('tindakan', function (Blueprint $table) {
                $table->dropForeign(['kunjungan_id']);
                $table->dropColumn('kunjungan_id');
            });
        }
    }
};