<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel tv_shows dengan relasi user_id agar setiap akun punya daftar kartun sendiri
     */
    public function up(): void
    {
        Schema::create('tv_shows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('subtitle');
            $table->string('channel');
            $table->string('category'); // Petualangan, Edukasi, Komedi, Fantasi
            $table->string('rating')->default('9.0');
            $table->string('seasons')->default('1 Musim');
            $table->text('image_url');
            $table->text('description');
            $table->json('episodes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tv_shows');
    }
};