<?php

namespace App\Filament\Resources\GameReviews\Pages;

use App\Filament\Resources\GameReviews\FavoritesResource;
use Filament\Resources\Pages\ManageRecords;

class ManageFavorites extends ManageRecords
{
    protected static string $resource = FavoritesResource::class;

    protected static ?string $title = 'Favorites';
}
