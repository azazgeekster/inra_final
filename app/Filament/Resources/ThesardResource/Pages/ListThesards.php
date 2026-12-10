<?php

namespace App\Filament\Resources\ThesardResource\Pages;

use App\Filament\Resources\ThesardResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListThesards extends ListRecords
{
    protected static string $resource = ThesardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
