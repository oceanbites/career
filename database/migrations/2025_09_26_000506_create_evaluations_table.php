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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
     
            $table->foreignId('registration_id')->constrained('registrations')->cascadeOnDelete();
            $table->tinyInteger('materi_pemahaman')->nullable(); 
            $table->tinyInteger('tujuan_kejelasan')->nullable();
            $table->tinyInteger('penyelenggaraan_keseluruhan')->nullable(); 
            $table->tinyInteger('fasilitas_pendukung')->nullable();
            $table->tinyInteger('manfaat_workshop')->nullable();
            $table->tinyInteger('pemahaman_klhs')->nullable();
            $table->enum('bersedia_ikut_lagi', ['YA', 'TIDAK'])->nullable(); 
            $table->enum('semester_saat_ini', ['1-2', '3-4', '5-6', '7 ke atas'])->nullable(); 
            $table->json('pelatihan_diikuti')->nullable(); 
            $table->enum('waktu_pelatihan', ['Dalam 6 bulan terakhir', 'Dalam 1 tahun terakhir', 'Lebih dari 1 tahun lalu', 'hari ini'])->nullable();
            $table->text('saran_perbaikan')->nullable(); 
            $table->text('pelatihan_dibutuhkan')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
