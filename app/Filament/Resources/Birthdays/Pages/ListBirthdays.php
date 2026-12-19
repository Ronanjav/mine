<?php

namespace App\Filament\Resources\Birthdays\Pages;

use App\Filament\Pages\ThisMonth;
use App\Filament\Resources\Birthdays\BirthdayResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBirthdays extends ListRecords
{
    protected static string $resource = BirthdayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('month')->label('Birthdays this month')->url(ThisMonth::getUrl()),
            CreateAction::make(),
        ];
    }
}
