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
    Schema::create('prestasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('kategori_prestasi_id')->constrained()->restrictOnDelete();
        $table->foreignId('tingkat_kejuaraan_id')->constrained()->restrictOnDelete();
        $table->string('nama_lomba');
        $table->string('penyelenggara');
        $table->date('tanggal_lomba');
        $table->string('juara');
        $table->string('pembimbing')->nullable();
        $table->string('bukti');
        $table->string('status')->default('menunggu');
        $table->text('catatan')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
