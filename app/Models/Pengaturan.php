<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
    ];

    /**
     * Ambil nilai pengaturan berdasarkan key dengan fallback default.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    /**
     * Simpan atau perbarui nilai pengaturan berdasarkan key.
     */
    public static function setValue(string $key, mixed $value, string $group = 'general', ?string $label = null): self
    {
        return static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'label' => $label,
            ]
        );
    }
}