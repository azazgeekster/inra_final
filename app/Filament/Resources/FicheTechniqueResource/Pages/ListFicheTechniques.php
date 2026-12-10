<?php

namespace App\Filament\Resources\FicheTechniqueResource\Pages;

use App\Filament\Resources\FicheTechniqueResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFicheTechniques extends ListRecords
{
    protected static string $resource = FicheTechniqueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
