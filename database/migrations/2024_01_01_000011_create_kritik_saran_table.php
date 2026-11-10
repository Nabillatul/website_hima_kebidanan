<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kritik_saran', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->default('Anonim');
            $table->string('email')->nullable();
            $table->enum('kategori', ['Kritik', 'Saran', 'Pertanyaan'])->default('Saran');
            $table->text('pesan');
            $table->boolean('sudah_dibaca')->default(false);
            $table->string('ip_address')->nullable(); // Untuk anti-spam
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kritik_saran');
    }
};
