<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProfilHima extends Model
{
    use HasFactory;

    protected $table = 'profil_hima';

    protected $fillable = [
        'nama_organisasi',
        'nama_kabinet',
        'tagline',
        'logo',
        'logo_kabinet',
        'foto_struktur',
        'profil',
        'visi',
        'tujuan',
        'misi',
        'email',
        'instagram',
        'whatsapp',
        'alamat_sekretariat',
    ];

    protected $casts = [
        'misi' => 'array',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return asset('storage/' . $this->logo);
        }
        if (file_exists(public_path('images/logo-hima.png'))) {
            return asset('images/logo-hima.png');
        }
        return null;
    }

    public function getLogoKabinetUrlAttribute(): ?string
    {
        if ($this->logo_kabinet && Storage::disk('public')->exists($this->logo_kabinet)) {
            return asset('storage/' . $this->logo_kabinet);
        }
        if (file_exists(public_path('images/logo-vibidan.png'))) {
            return asset('images/logo-vibidan.png');
        }
        return null;
    }

    public function getFotoStrukturUrlAttribute(): ?string
    {
        if ($this->foto_struktur && Storage::disk('public')->exists($this->foto_struktur)) {
            return asset('storage/' . $this->foto_struktur);
        }
        return null;
    }

    /**
     * Ambil profil HIMA (selalu satu record).
     */
    public static function getInstance(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }
}
