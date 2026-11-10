<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_hima', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('tagline');
            $table->string('logo_kabinet')->nullable()->after('logo');
            $table->string('foto_struktur')->nullable()->after('logo_kabinet');
        });
    }

    public function down(): void
    {
        Schema::table('profil_hima', function (Blueprint $table) {
            $table->dropColumn(['logo', 'logo_kabinet', 'foto_struktur']);
        });
    }
};

