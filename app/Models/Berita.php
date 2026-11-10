<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'gambar',
        'isi',
        'sematkan_beranda',
        'status',
        'tanggal_terbit',
        'user_id',
    ];

    protected $casts = [
        'sematkan_beranda' => 'boolean',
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
     * URL gambar berita.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }
        return null;
    }

    /**
     * Ringkasan isi (200 karakter pertama, strip HTML).
     */
    public function getRingkasanAttribute(): string
    {
        return Str::limit(strip_tags($this->isi), 200);
    }
}
