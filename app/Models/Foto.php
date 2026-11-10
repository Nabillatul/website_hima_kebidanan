<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';

    protected $fillable = [
        'album_id',
        'path',
        'caption',
        'is_sampul',
        'urutan',
    ];

    protected $casts = [
        'is_sampul' => 'boolean',
    ];

    /**
     * Relasi ke album.
     */
    public function album()
    {
        return $this->belongsTo(Album::class, 'album_id');
    }

    /**
     * URL lengkap foto.
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
