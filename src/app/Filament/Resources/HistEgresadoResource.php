<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HistEgresadoResource\Pages;
use App\Models\HistEgresado;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HistEgresadoResource extends Resource
{
    protected static ?string $model = HistEgresado::class;

    protected static ?string $navigationGroup = 'Estudiantes';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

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
                Forms\Components\Select::make('promocion_id')
                    ->relationship('promocion', 'nombre')
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('indice')
                    ->numeric()
                    ->step(0.01),
                Forms\Components\TextInput::make('posicion_gen')
                    ->numeric(),
                Forms\Components\TextInput::make('total_gen')
                    ->numeric(),
                Forms\Components\TextInput::make('posicion_esp')
                    ->numeric(),
                Forms\Components\TextInput::make('total_esp')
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
                Tables\Columns\TextColumn::make('estudiante.primer_nombre')
                    ->searchable()
                    ->label('Nombre'),
                Tables\Columns\TextColumn::make('promocion.nombre')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('indice')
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
            'index' => Pages\ManageHistEgresados::route('/'),
        ];
    }
}
