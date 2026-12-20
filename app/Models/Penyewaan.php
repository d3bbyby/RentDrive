<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';

    protected $fillable = [
        'kode_booking', 'user_id', 'mobil_id', 'sopir_id',
        'tanggal_mulai', 'tanggal_selesai', 'jam_pengambilan', 'durasi_hari',
        'lokasi_pengambilan', 'layanan', 'biaya_mobil', 'biaya_sopir',
        'total_biaya', 'nominal_dp', 'skema_pembayaran', 'status_booking', 'catatan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }

    public function sopir(): BelongsTo
    {
        return $this->belongsTo(Sopir::class, 'sopir_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'penyewaan_id');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'penyewaan_id');
    }
}