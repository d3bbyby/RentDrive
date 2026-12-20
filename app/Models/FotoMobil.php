<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoMobil extends Model
{
    protected $table = 'foto_mobil';

    protected $fillable = [
        'mobil_id',
        'path_foto',
        'caption',
        'urutan',
    ];

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class, 'mobil_id');
    }
}