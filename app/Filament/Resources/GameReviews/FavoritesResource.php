<?php

namespace App\Filament\Resources\GameReviews;

use App\Filament\Resources\GameReviews\Pages\ManageFavorites;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class FavoritesResource extends GameReviewResource
{
    protected static ?string $slug = 'favorites';

    protected static ?string $navigationLabel = 'Favorites';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('favorite', true);
    }

    public static function getPages(): array
    {
        return ['index' => ManageFavorites::route('/')];
    }
}
