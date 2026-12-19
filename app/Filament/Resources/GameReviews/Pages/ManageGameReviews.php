<?php

namespace App\Filament\Resources\GameReviews\Pages;

use App\Filament\Resources\GameReviews\GameReviewResource;
use App\Models\GameReview;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageGameReviews extends ManageRecords
{
    protected static string $resource = GameReviewResource::class;

    protected static ?string $title = 'My game reviews';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Rate game')->modalHeading('Rate a game')->createAnother(false)
                ->using(function (array $data): GameReview {
                    $review = new GameReview($data);
                    $review->review = '';
                    $review->user_id = auth()->id();
                    $review->save();

                    return $review;
                }),
        ];
    }
}
