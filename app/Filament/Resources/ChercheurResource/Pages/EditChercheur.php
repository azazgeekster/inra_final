<?php

namespace App\Filament\Resources\ChercheurResource\Pages;

use App\Filament\Resources\ChercheurResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChercheur extends EditRecord
{
    protected static string $resource = ChercheurResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
