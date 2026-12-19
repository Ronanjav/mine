<?php

namespace App\Filament\Resources\Tasks\Tables;

use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Task;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('completion')
                    ->label('')
                    ->state(fn (Task $record): string => $record->status)
                    ->icon(fn (string $state): Heroicon => $state === 'Pending' ? Heroicon::OutlinedStop : Heroicon::CheckCircle)
                    ->color(fn (string $state): string => $state === 'Pending' ? 'gray' : 'success')
                    ->tooltip(fn (string $state): string => $state === 'Pending' ? 'Mark complete' : 'Completed')
                    ->extraAttributes(fn (string $state): array => [
                        'role' => 'img',
                        'aria-label' => $state === 'Pending' ? 'Mark complete' : 'Completed',
                    ])
                    ->disabledClick(fn (Task $record): bool => $record->status !== 'Pending')
                    ->action(
                        Action::make('complete')
                            ->visible(fn (Task $record): bool => $record->status === 'Pending')
                            ->action(fn (Task $record): bool => $record->update(['status' => 'Completed']))
                    ),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('due_date')
                    ->date()
                    ->placeholder('Unscheduled')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->iconButton()->tooltip('View')
                    ->url(fn (Task $record): string => TaskResource::getUrl('view', ['record' => $record])),
                EditAction::make()->iconButton()->tooltip('Edit')
                    ->url(fn (Task $record): string => TaskResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make()->iconButton()->tooltip('Delete'),
            ]);
    }
}
