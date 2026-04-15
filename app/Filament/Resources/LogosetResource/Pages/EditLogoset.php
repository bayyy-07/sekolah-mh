<?php

namespace App\Filament\Resources\LogosetResource\Pages;

use App\Filament\Resources\LogosetResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLogoset extends EditRecord
{
    protected static string $resource = LogosetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
