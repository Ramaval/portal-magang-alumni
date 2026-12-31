<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perusahaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->string('bidang', 100)->nullable()->index();
            $table->string('alamat')->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('website')->nullable();
            $table->boolean('terverifikasi')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaan');
    }
};
