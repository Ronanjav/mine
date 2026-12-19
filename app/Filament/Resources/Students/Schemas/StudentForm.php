<?php

namespace App\Filament\Resources\Students\Schemas;

use App\Enums\StudentEnums;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student Information')
                    ->description('Please fill out the student information below.')
                    ->columnSpanFull()
                    ->columns(4)
                    ->schema([
                        TextInput::make('id_number')
                            ->label('ID Number')
                            ->placeholder('Enter ID Number')
                            ->maxlength(5)
                            ->required(),
                        TextInput::make('name')
                            ->label('Name')
                            ->columnSpan(2)
                            ->required(),
                        Select::make('gender')
                            ->label('Gender')
                            ->options(StudentEnums::getGenderOptions())
                            ->required(),
                        Select::make('year_level')
                            ->label('Year Level')
                            ->options(StudentEnums::getYearLevelOptions())
                            ->required(),
                        Select::make('course')
                            ->label('Course')
                            ->options(StudentEnums::getCourseOptions())
                            ->multiple()
                            ->required(),
                    ]),
            ]);
    }
}
