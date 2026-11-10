<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KritikSaran extends Model
{
    use HasFactory;

    protected $table = 'kritik_saran';

    protected $fillable = [
        'nama',
        'email',
        'kategori',
        'pesan',
        'sudah_dibaca',
        'ip_address',
    ];

    protected $casts = [
        'sudah_dibaca' => 'boolean',
    ];

    /**
     * Scope pesan yang belum dibaca.
     */
    public function scopeBelumDibaca($query)
    {
        return $query->where('sudah_dibaca', false);
    }
}
