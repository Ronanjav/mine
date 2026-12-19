<?php

namespace App\Filament\Resources\Grades\Schemas;

use App\Enums\StudentEnums;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GradeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('student_id')
                    ->label('Student Name')
                    ->relationship('student', 'name')
                    ->autofocus()
                    ->required(),
                Select::make('subject')
                    ->label('Subject')
                    ->options(StudentEnums::getSubjectOptions())->required(),
                TextInput::make('grade')
                    ->label('Grade')
                    ->prefix('xx.xx: ')
                    ->step(0.01)
                    ->required()
                    ->numeric(),
                Textarea::make('remarks')
                    ->label('Remarks')
                    ->rows(3)
                    ->maxLength(500)
                    ->required(),
            ]);
    }
}
