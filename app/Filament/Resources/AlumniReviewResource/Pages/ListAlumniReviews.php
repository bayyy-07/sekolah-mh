<?php

namespace App\Filament\Resources\AlumniReviewResource\Pages;

use App\Filament\Resources\AlumniReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAlumniReviews extends ListRecords
{
    protected static string $resource = AlumniReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
