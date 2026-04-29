<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Iklan extends Model
{
    use HasFactory;

    protected $table = 'iklan';

    protected $fillable = [
        'judul',
        'gambar',
        'link',
        'posisi',
        'status',
        'mulai_tayang',
        'selesai_tayang',
        'views',
        'clicks',
    ];

    protected $casts = [
        'mulai_tayang' => 'datetime',
        'selesai_tayang' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    // Iklan aktif + sesuai jadwal
    public function scopeAktif(Builder $query)
    {
        return $query->where('status', 'aktif')
            ->where(function ($q) {
                $q->whereNull('mulai_tayang')
                  ->orWhere('mulai_tayang', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('selesai_tayang')
                  ->orWhere('selesai_tayang', '>=', now());
            });
    }

    // Berdasarkan posisi
    public function scopePosisi(Builder $query, $posisi)
    {
        return $query->where('posisi', $posisi);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function incrementClicks()
    {
        $this->increment('clicks');
    }
}