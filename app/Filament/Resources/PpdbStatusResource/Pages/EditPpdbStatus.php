<?php

namespace App\Filament\Resources\PpdbStatusResource\Pages;

use App\Filament\Resources\PpdbStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPpdbStatus extends EditRecord
{
    protected static string $resource = PpdbStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
