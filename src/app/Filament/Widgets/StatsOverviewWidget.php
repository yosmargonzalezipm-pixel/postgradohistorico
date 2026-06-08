<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Estudiante;
use App\Models\Sede;
use App\Models\Promocione;
use App\Models\Programa;
use App\Models\Universidades;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make("Total Estudiantes", Estudiante::count())
                ->description("Registrados en el sistema")
                ->descriptionIcon("heroicon-o-user-group")
                ->color("success"),
            Stat::make("Promociones", Promocione::count())
                ->description("Promociones registradas")
                ->descriptionIcon("heroicon-o-star")
                ->color("warning"),
            Stat::make("Sedes", Sede::count())
                ->description("Sedes activas")
                ->descriptionIcon("heroicon-o-building-library")
                ->color("info"),
            Stat::make("Universidades", Universidades::count())
                ->description("Instituciones registradas")
                ->descriptionIcon("heroicon-o-building-office")
                ->color("gray"),
        ];
    }
}
