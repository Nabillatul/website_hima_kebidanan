<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $table = 'agenda';

    protected $fillable = [
        'nama_kegiatan',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'keterangan',
        'persyaratan_peserta',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Scope agenda yang akan datang.
     */
    public function scopeAkanDatang($query)
    {
        return $query->where('tanggal', '>=', Carbon::today());
    }

    /**
     * Scope agenda yang sudah selesai.
     */
    public function scopeSelesai($query)
    {
        return $query->where('tanggal', '<', Carbon::today());
    }

    /**
     * Cek apakah agenda sudah selesai.
     */
    public function getIsSelesaiAttribute(): bool
    {
        if (!$this->tanggal) return false;
        return $this->tanggal->lt(Carbon::today());
    }

    /**
     * Label status otomatis berdasarkan tanggal.
     */
    public function getStatusLabelAttribute(): string
    {
        if (!$this->tanggal) return 'Akan Datang';
        if ($this->tanggal->isToday()) {
            return 'Berlangsung';
        }
        if ($this->tanggal->gt(Carbon::today())) {
            return 'Akan Datang';
        }
        return 'Selesai';
    }
}
