<?php

namespace App\Models;

use Database\Factories\GameReviewFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GameReview extends Model
{
    /** @use HasFactory<GameReviewFactory> */
    use HasFactory;

    public const GENRES = ['Action', 'Adventure', 'Fighting', 'Horror', 'Platformer', 'Puzzle', 'Racing', 'RPG', 'Shooter', 'Simulation', 'Sports', 'Strategy', 'Other'];

    public const RATINGS = [5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★', 0 => 'Wishlist'];

    protected $fillable = ['title', 'platform', 'genre', 'rating', 'review', 'image', 'favorite'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::updated(function (GameReview $review): void {
            if ($review->wasChanged('image') && $review->getOriginal('image')) {
                Storage::disk('local')->delete($review->getOriginal('image'));
            }
        });

        static::deleted(function (GameReview $review): void {
            if ($review->image) {
                Storage::disk('local')->delete($review->image);
            }
        });
    }
}
