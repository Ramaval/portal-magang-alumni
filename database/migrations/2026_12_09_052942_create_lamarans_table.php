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
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelamar_id')->constrained('pelamars')->cascadeOnDelete();
            $table->foreignId('lowongan_id')->constrained('lowongans')->cascadeOnDelete();
            $table->foreignId('cv_id')->nullable()->constrained('dokumens')->nullOnDelete();
            $table->foreignId('portofolio_id')->nullable()->constrained('dokumens')->nullOnDelete();
            $table->foreignId('tahap_seleksi_id')->constrained('tahap_seleksis')->restrictOnDelete();
            $table->string('status', 10)->default('proses')->index(); // proses | diterima | ditolak
            $table->text('surat_lamaran')->nullable();
            $table->text('catatan_perusahaan')->nullable();
            $table->timestamps();

            // Mencegah lamaran ganda sampai level basis data.
            $table->unique(['pelamar_id', 'lowongan_id']);
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
