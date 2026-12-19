<?php

namespace App\Filament\Resources\GameReviews;

use App\Filament\Resources\GameReviews\Pages\ManageGameReviews;
use App\Models\GameReview;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GameReviewResource extends Resource
{
    protected static ?string $model = GameReview::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPuzzlePiece;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'My Games';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('title')->label('Game title')->required()->maxLength(255),
            TextInput::make('platform')->placeholder('PC, PS5, Switch…')->required()->maxLength(255),
            Select::make('genre')->options(array_combine(GameReview::GENRES, GameReview::GENRES))->required(),
            Select::make('rating')->options(GameReview::RATINGS)->default(0)->required(),
            Toggle::make('favorite')->label('Add to favorites'),
            Textarea::make('review')->rows(3)->maxLength(2000)->columnSpanFull()
                ->dehydrateStateUsing(fn (?string $state): string => $state ?? ''),
            FileUpload::make('image')->label('Cover or screenshot')->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                ->disk('local')->visibility('private')->preventFilePathTampering()
                ->directory(fn (): string => 'game-reviews/'.auth()->id())
                ->helperText('JPG, PNG or WebP up to 5 MB')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->searchable(['review'])
            ->recordTitleAttribute('title')
            ->emptyStateHeading('No games here yet')
            ->emptyStateDescription('Add a game or update its rating in My Games.')
            ->columns([
                ImageColumn::make('image')->disk('local')->visibility('private')
                    ->imageWidth(100)->imageHeight(72)->extraImgAttributes(['style' => 'border-radius: 8px; object-fit: cover']),
                TextColumn::make('title')->label('Game')->weight('bold')->searchable(['title', 'platform'])->wrap()
                    ->description(fn (GameReview $record): string => $record->platform),
                TextColumn::make('genre')->badge(),
                TextColumn::make('rating')->color('warning')
                    ->formatStateUsing(fn (int $state): string => GameReview::RATINGS[$state]),
                TextColumn::make('review')->wrap()->placeholder('-'),
                TextColumn::make('updated_at')->label('Updated')->date()->timezone('Asia/Manila')->sortable(),
            ])
            ->filters([
                SelectFilter::make('genre')->options(array_combine(GameReview::GENRES, GameReview::GENRES)),
                SelectFilter::make('rating')->options(GameReview::RATINGS),
            ])
            ->recordActions([
                EditAction::make()->iconButton()->tooltip('Edit review'),
                DeleteAction::make()->iconButton()->tooltip('Delete game')->modalHeading('Delete game from all lists?'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGameReviews::route('/'),
        ];
    }
}
