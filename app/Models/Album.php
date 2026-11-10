<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $table = 'album';

    protected $fillable = [
        'nama_album',
        'slug',
        'deskripsi',
        'foto_sampul',
        'tanggal_kegiatan',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];

    /**
     * Relasi ke foto-foto dalam album.
     */
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'album_id');
    }

    /**
     * Foto sampul album.
     */
    public function getFotoSampulUrlAttribute(): ?string
    {
        // Cek foto sampul yang dipilih
        if ($this->foto_sampul) {
            return asset('storage/' . $this->foto_sampul);
        }
        // Fallback ke foto pertama
        $firstFoto = $this->fotos()->first();
        if ($firstFoto) {
            return asset('storage/' . $firstFoto->path);
        }
        return null;
    }

    /**
     * Jumlah foto dalam album.
     */
    public function getJumlahFotoAttribute(): int
    {
        return $this->fotos()->count();
    }
}
