<?php

namespace App\Filament\Resources\HistMatriResource\Pages;

use App\Filament\Resources\HistMatriResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageHistMatris extends ManageRecords
{
    protected static string $resource = HistMatriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
