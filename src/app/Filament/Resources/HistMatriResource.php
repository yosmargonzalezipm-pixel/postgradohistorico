<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HistMatriResource\Pages;
use App\Models\HistMatri;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HistMatriResource extends Resource
{
    protected static ?string $model = HistMatri::class;

    protected static ?string $navigationGroup = 'Estudiantes';

    protected static ?string $navigationIcon = 'heroicon-o-document';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('estudiante_id')
                    ->relationship('estudiante', 'cedula')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->cedula} - {$record->primer_nombre} {$record->primer_apellido}"),
                Forms\Components\Select::make('lapso_id')
                    ->relationship('lapso', 'codigo')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('curso_id')
                    ->relationship('curso', 'nombre')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('programa_id')
                    ->relationship('programa', 'nombre')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('sede_id')
                    ->relationship('sede', 'nombre')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('especialidad_id')
                    ->relationship('especialidad', 'nombre')
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('nota')
                    ->numeric()
                    ->step(0.01),
                Forms\Components\TextInput::make('uc')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('estudiante.cedula')
                    ->searchable()
                    ->label('Cédula'),
                Tables\Columns\TextColumn::make('lapso.codigo')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('curso.nombre')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nota')
                    ->sortable(),
                Tables\Columns\TextColumn::make('uc')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageHistMatris::route('/'),
        ];
    }
}
