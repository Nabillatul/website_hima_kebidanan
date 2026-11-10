<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel_edukasi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->enum('kategori', [
                'Kehamilan',
                'Persalinan',
                'Nifas',
                'Bayi Baru Lahir',
                'Kesehatan Reproduksi',
                'Lainnya'
            ])->default('Lainnya');
            $table->string('gambar')->nullable();
            $table->longText('isi');
            $table->text('sumber_referensi')->nullable();
            $table->string('penulis')->nullable();
            $table->enum('status', ['draft', 'publish'])->default('draft');
            $table->timestamp('tanggal_terbit')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_edukasi');
    }
};
