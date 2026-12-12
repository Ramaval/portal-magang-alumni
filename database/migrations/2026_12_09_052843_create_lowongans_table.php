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
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaan')->cascadeOnDelete();
            $table->string('judul',150);
            $table->text('deskripsi');
            $table->string('bidang',100)->index();
            $table->string('lokasi',100)->index();
            $table->string('tipe',20)->index();
            $table->unsignedInteger('gaji_min')->nullable();
            $table->unsignedInteger('gaji_maks')->nullable();
            $table->unsignedSmallInteger('kuota')->default(1);
            $table->date('batas_lamaran');
            $table->string('status',10)->default('buka')->index();
            $table->timestamps();
        });

        Schema::create('lowongan_keahlian',function(Blueprint $table){
            $table->foreignId('lowongan_id')->constrained('lowongans')->cascadeonDelete();
            $table->foreignId('keahlian_id')->constrained('keahlians')->cascadeOnDelete();
            $table->primary(['lowongan_id', 'keahlian_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        schema::dropIfexists('lowongans_keahlian');
        Schema::dropIfExists('lowongans');
    }
};
