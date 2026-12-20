<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'penyewaan_id',
        'tanggal_kembali_aktual',
        'jam_kembali_aktual',
        'keterlambatan_jam',
        'denda_keterlambatan',
        'denda_kerusakan',
        'total_denda',
        'kondisi_kendaraan',
        'catatan_pengembalian',
        'dikonfirmasi_oleh',
    ];

    protected $casts = [
        'tanggal_kembali_aktual' => 'date',
        'denda_keterlambatan' => 'decimal:2',
        'denda_kerusakan' => 'decimal:2',
        'total_denda' => 'decimal:2',
    ];

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class, 'penyewaan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }
}