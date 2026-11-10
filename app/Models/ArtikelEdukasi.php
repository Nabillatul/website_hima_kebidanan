<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ArtikelEdukasi extends Model
{
    use HasFactory;

    protected $table = 'artikel_edukasi';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'gambar',
        'isi',
        'sumber_referensi',
        'penulis',
        'status',
        'tanggal_terbit',
        'user_id',
    ];

    protected $casts = [
        'tanggal_terbit' => 'datetime',
    ];

    /**
     * Relasi ke user penulis.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope hanya yang dipublish.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'publish');
    }

    /**
     * URL gambar artikel.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }
        return null;
    }

    /**
     * Ringkasan isi (150 karakter pertama, strip HTML).
     */
    public function getRingkasanAttribute(): string
    {
        return Str::limit(strip_tags($this->isi), 150);
    }
}
