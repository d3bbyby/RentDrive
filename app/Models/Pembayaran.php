<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'penyewaan_id', 'kode_pembayaran', 'jenis_pembayaran',
        'metode_pembayaran', 'jumlah_bayar', 'bukti_transfer',
        'status_pembayaran', 'tanggal_bayar', 'diverifikasi_oleh', 'catatan_admin',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
    ];

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class, 'penyewaan_id');
    }
}