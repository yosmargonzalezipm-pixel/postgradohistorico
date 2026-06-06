<?php

namespace App\Filament\Resources\UniversidadesResource\Pages;

use App\Filament\Resources\UniversidadesResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageUniversidades extends ManageRecords
{
    protected static string $resource = UniversidadesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
