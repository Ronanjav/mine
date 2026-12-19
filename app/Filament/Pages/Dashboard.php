<?php

namespace App\Filament\Pages;

use App\Filament\Resources\GameReviews\GameReviewResource;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Dashboard extends Page implements HasTable
{
    public static function canAccess(): bool
    {
        return auth()->user()?->isPanelManager() ?? false;
    }

    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?int $navigationSort = -1;

    public function content(Schema $schema): Schema
    {
        $ratings = GameReviewResource::getEloquentQuery()->where('rating', '>', 0)->pluck('rating');

        return $schema->components([
            Grid::make(3)->schema([
                Stat::make('Games reviewed', $ratings->count())
                    ->icon(Heroicon::OutlinedPuzzlePiece)
                    ->url(GameReviewResource::getUrl()),
                Stat::make('Average rating', $ratings->isEmpty() ? 'No ratings yet' : number_format($ratings->avg(), 1).' / 5')
                    ->icon(Heroicon::OutlinedStar)
                    ->color('warning'),
                Stat::make('Five-star games', $ratings->filter(fn (int $rating): bool => $rating === 5)->count())
                    ->icon(Heroicon::OutlinedTrophy)
                    ->color('success'),
            ]),
            EmbeddedTable::make(),
        ]);
    }

    public function table(Table $table): Table
    {
        return GameReviewResource::table($table)
            ->query(GameReviewResource::getEloquentQuery()->where('rating', '>', 0))
            ->heading('Recent game reviews')
            ->recordActions([])
            ->defaultPaginationPageOption(5);
    }
}
