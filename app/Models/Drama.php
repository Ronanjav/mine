<?php

namespace App\Models;

use Database\Factories\DramaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drama extends Model
{
    /** @use HasFactory<DramaFactory> */
    use HasFactory;

    public const GENRES = ['Romance', 'Fantasy', 'Mystery', 'Thriller', 'Comedy', 'Sci-fi', 'Historical', 'Family', 'Other'];

    public const STATUSES = ['planned' => 'Plan to watch', 'watching' => 'Watching', 'completed' => 'Completed', 'paused' => 'On hold', 'dropped' => 'Dropped'];

    protected $fillable = ['title', 'genre', 'watch_url', 'status', 'episodes_watched', 'total_episodes', 'rating', 'review'];

    protected static function booted(): void
    {
        static::saving(function (Drama $drama): void {
            if ($drama->status === 'completed') {
                $drama->episodes_watched = $drama->total_episodes;
            } elseif ($drama->episodes_watched == $drama->total_episodes) {
                $drama->status = 'completed';
            } elseif ($drama->status === 'planned' && $drama->episodes_watched > 0) {
                $drama->status = 'watching';
            }
        });
    }
}
