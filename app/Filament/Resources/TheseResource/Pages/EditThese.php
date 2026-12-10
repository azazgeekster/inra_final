<?php

namespace App\Filament\Resources\TheseResource\Pages;

use App\Filament\Resources\TheseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditThese extends EditRecord
{
    protected static string $resource = TheseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
