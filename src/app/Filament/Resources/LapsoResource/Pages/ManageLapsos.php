<?php

namespace App\Filament\Resources\LapsoResource\Pages;

use App\Filament\Resources\LapsoResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageLapsos extends ManageRecords
{
    protected static string $resource = LapsoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
