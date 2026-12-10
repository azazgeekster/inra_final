<?php

namespace App\Filament\Resources\ChercheurResource\Pages;

use App\Filament\Resources\ChercheurResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChercheurs extends ListRecords
{
    protected static string $resource = ChercheurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
