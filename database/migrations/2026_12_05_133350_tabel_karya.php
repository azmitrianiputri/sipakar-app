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
        Schema::create('karya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_karya_id')->constrained('kategori_karya')->restrictOnDelete();
            $table->string('judul_karya');
            $table->string('sumber_karya')->nullable();
            $table->year('tahun_pembuatan')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('file_karya');
            $table->string('tautan_proyek')->nullable();
            $table->string('thumbnail')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karya');
    }
};
