<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'arabic_words',
        'translation',
        'footnotes',
    ];

    protected $casts = [
        'arabic_words' => 'array',
    ];

    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class);
    }
}
