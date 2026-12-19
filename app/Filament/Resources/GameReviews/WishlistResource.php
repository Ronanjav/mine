<?php

namespace App\Filament\Resources\GameReviews;

use App\Filament\Resources\GameReviews\Pages\ManageWishlist;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class WishlistResource extends GameReviewResource
{
    protected static ?string $slug = 'wishlist';

    protected static ?string $navigationLabel = 'Wishlist';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookmark;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('rating', 0);
    }

    public static function getPages(): array
    {
        return ['index' => ManageWishlist::route('/')];
    }
}
