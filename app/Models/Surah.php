<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surah extends Model
{
    protected $fillable = [
        'arabic',
        'latin',
        'transliteration',
        'translation',
        'num_ayah',
        'page',
        'location',
    ];

    public function ayahs(): HasMany
    {
        return $this->hasMany(Ayah::class);
    }
}
