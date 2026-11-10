<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_hima', function (Blueprint $table) {
            $table->id();
            $table->string('nama_organisasi')->default('HIMA Kebidanan');
            $table->string('nama_kabinet')->default('Kabinet Vibidan');
            $table->string('tagline')->default('Level Up, Show Up, Glow Up');
            $table->text('profil')->nullable();
            $table->text('visi')->nullable();
            $table->text('tujuan')->nullable();
            $table->json('misi')->nullable(); // Array misi
            $table->string('email')->nullable();
            $table->string('instagram')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('alamat_sekretariat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_hima');
    }
};
