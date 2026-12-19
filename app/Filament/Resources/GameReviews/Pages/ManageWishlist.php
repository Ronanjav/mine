<?php

namespace App\Filament\Resources\GameReviews\Pages;

use App\Filament\Resources\GameReviews\WishlistResource;
use Filament\Resources\Pages\ManageRecords;

class ManageWishlist extends ManageRecords
{
    protected static string $resource = WishlistResource::class;

    protected static ?string $title = 'Wishlist';
}
