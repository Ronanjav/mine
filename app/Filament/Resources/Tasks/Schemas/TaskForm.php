<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->autofocus()
                    ->required()
                    ->maxLength(255),
                Select::make('status')
                    ->hiddenOn('create')
                    ->options([
                        'Pending' => 'Pending',
                        'Completed' => 'Completed',
                    ])
                    ->required(),
                DatePicker::make('due_date'),
                Textarea::make('notes')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),
            ]);
    }
}
