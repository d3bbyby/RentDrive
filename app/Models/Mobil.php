<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mobil extends Model
{
    protected $table = 'mobil';

    protected $fillable = [
        'kategori_id', 'nama_mobil', 'merek', 'plat_nomor', 'tahun', 'warna',
        'kapasitas_penumpang', 'transmisi', 'bahan_bakar', 'harga_per_hari',
        'status', 'is_popular', 'fasilitas', 'deskripsi', 'foto_utama',
    ];

    protected $casts = [
        'fasilitas' => 'array',
        'is_popular' => 'boolean',
        'harga_per_hari' => 'decimal:2',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriMobil::class, 'kategori_id');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(FotoMobil::class, 'mobil_id');
    }

    public function penyewaan(): HasMany
    {
        return $this->hasMany(Penyewaan::class, 'mobil_id');
    }

    /** Penyewaan yang sedang aktif pada hari ini. */
    public function activeRental(): HasMany
    {
        return $this->hasMany(Penyewaan::class, 'mobil_id')
            ->whereIn('status_booking', ['Dikonfirmasi', 'Sedang Berjalan'])
            ->whereDate('tanggal_mulai', '<=', now()->toDateString())
            ->whereDate('tanggal_selesai', '>=', now()->toDateString())
            ->latest('tanggal_mulai');
    }
}