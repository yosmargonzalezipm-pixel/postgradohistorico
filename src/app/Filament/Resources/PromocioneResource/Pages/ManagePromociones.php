<?php

namespace App\Filament\Resources\PromocioneResource\Pages;

use App\Filament\Resources\PromocioneResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManagePromociones extends ManageRecords
{
    protected static string $resource = PromocioneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
