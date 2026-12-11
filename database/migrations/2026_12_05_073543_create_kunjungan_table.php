<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pasien_id')
          ->constrained('pasien')
          ->onDelete('cascade');
        $table->foreignId('user_id')
          ->constrained('users')
          ->onDelete('cascade');
        $table->date('tanggal_kunjungan');
        $table->text('keluhan');
        $table->string('tekanan_darah')->nullable();
        $table->decimal('berat_badan', 5, 2)->nullable();
        $table->text('catatan')->nullable();
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
