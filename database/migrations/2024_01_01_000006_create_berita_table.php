<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->enum('kategori', ['Berita', 'Pengumuman'])->default('Berita');
            $table->string('gambar')->nullable();
            $table->longText('isi');
            $table->boolean('sematkan_beranda')->default(false);
            $table->enum('status', ['draft', 'publish'])->default('draft');
            $table->timestamp('tanggal_terbit')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
