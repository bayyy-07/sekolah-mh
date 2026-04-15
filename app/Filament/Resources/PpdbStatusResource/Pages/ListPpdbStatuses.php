<?php

namespace App\Filament\Resources\PpdbStatusResource\Pages;

use App\Filament\Resources\PpdbStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPpdbStatuses extends ListRecords
{
    protected static string $resource = PpdbStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
