<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sopir extends Model
{
    protected $table = 'sopir';

    protected $fillable = [
        'nama_sopir',
        'phone',
        'no_sim',
        'alamat',
        'tarif_per_hari',
        'status',
        'foto',
    ];

    protected $casts = [
        'tarif_per_hari' => 'decimal:2',
    ];

    public function penyewaan(): HasMany
    {
        return $this->hasMany(Penyewaan::class, 'sopir_id');
    }
}