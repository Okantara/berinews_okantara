<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iklan', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('gambar', 255);
            $table->string('link', 255);
            
            $table->enum('posisi', ['header', 'sidebar', 'footer', 'in_article']);
            $table->enum('status', ['aktif', 'nonaktif'])->default('nonaktif');

            $table->dateTime('mulai_tayang')->nullable();
            $table->dateTime('selesai_tayang')->nullable();

            $table->integer('views')->default(0);
            $table->integer('clicks')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iklan');
    }
};