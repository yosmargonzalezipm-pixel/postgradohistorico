<?php

namespace App\Filament\Resources\HistEgresadoResource\Pages;

use App\Filament\Resources\HistEgresadoResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageHistEgresados extends ManageRecords
{
    protected static string $resource = HistEgresadoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
