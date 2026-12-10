<?php

namespace App\Filament\Resources\TheseResource\Pages;

use App\Filament\Resources\TheseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTheses extends ListRecords
{
    protected static string $resource = TheseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
