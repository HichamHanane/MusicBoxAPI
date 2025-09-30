<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Song extends Model
{
    use HasFactory;

    // Mass assignment protection
    protected $fillable = ['album_id', 'title', 'duration_seconds'];

    /**
     * Get the album that the song belongs to.
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }
}