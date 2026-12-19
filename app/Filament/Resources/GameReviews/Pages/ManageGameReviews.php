<?php

namespace App\Filament\Resources\GameReviews\Pages;

use App\Filament\Resources\GameReviews\GameReviewResource;
use App\Models\GameReview;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageGameReviews extends ManageRecords
{
    protected static string $resource = GameReviewResource::class;

    protected static ?string $title = 'My Games';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Add game')->createAnother(false)
                ->using(fn (array $data): GameReview => auth()->user()->games()->create($data)),
        ];
    }
}
