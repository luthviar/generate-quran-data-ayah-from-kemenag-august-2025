<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ayah extends Model
{
    protected $fillable = [
        'surah_id',
        'ayah',
        'page',
        'quarter_hizb',
        'juz',
        'manzil',
        'arabic',
        'kitabah',
        'latin',
        'translation',
        'footnotes',
    ];

    protected $casts = [
        'quarter_hizb' => 'decimal:2',
    ];

    public function arabicWords(): HasMany
    {
        return $this->hasMany(ArabicWord::class);
    }

    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class);
    }
}
