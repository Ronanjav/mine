<?php

namespace App\Filament\Pages;

use App\Filament\Resources\GameReviews\GameReviewResource;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class TodaysReviews extends Page implements HasTable
{
    public static function canAccess(): bool
    {
        return auth()->user()?->isPanelManager() ?? false;
    }

    use InteractsWithTable;

    protected static ?string $title = "Today's Reviews";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?int $navigationSort = 2;

    public function content(Schema $schema): Schema
    {
        return $schema->components([EmbeddedTable::make()]);
    }

    public function table(Table $table): Table
    {
        $today = CarbonImmutable::today('Asia/Manila');
        $reviews = GameReviewResource::getEloquentQuery()->where('rating', '>', 0)
            ->where('updated_at', '>=', $today->utc())
            ->where('updated_at', '<', $today->addDay()->utc());

        return GameReviewResource::table($table)
            ->query($reviews)
            ->heading($today->format('l, F j, Y'))
            ->recordActions([])
            ->emptyStateHeading('No reviews today')
            ->emptyStateDescription('Rate a game or update a review in My Games.');
    }
}
