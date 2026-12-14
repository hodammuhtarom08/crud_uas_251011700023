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
        Schema::create('aplikasi_mobiles', function (Blueprint $table) {
            $table->id();
            $table->string('id_aplikasi', 30)->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_aplikasi', 150);
            $table->string('developer', 150);
            $table->string('versi', 30);
            $table->text('deskripsi');
            $table->string('kategori', 60)->nullable();
            $table->string('platform', 60)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aplikasi_mobiles');
    }
};
