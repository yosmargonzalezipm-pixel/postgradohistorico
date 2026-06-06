<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EstudianteResource\Pages;
use App\Models\Ciudad;
use App\Models\Estado;
use App\Models\Estudiante;
use App\Models\Municipio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class EstudianteResource extends Resource
{
    protected static ?string $model = Estudiante::class;

    protected static ?string $navigationGroup = 'Estudiantes';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('cedula')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('primer_nombre')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('segundo_nombre')
                    ->maxLength(255),
                Forms\Components\TextInput::make('primer_apellido')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('segundo_apellido')
                    ->maxLength(255),
                Forms\Components\TextInput::make('nacionalidad')
                    ->maxLength(255),
                Forms\Components\DatePicker::make('fecha_nacimiento'),
                Forms\Components\Select::make('sexo')
                    ->options([
                        'Masculino' => 'Masculino',
                        'Femenino' => 'Femenino',
                    ]),
                Forms\Components\Textarea::make('direccion'),
                Forms\Components\TextInput::make('telefono_movil')
                    ->maxLength(255),
                Forms\Components\TextInput::make('telefono_local')
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255),
                Forms\Components\Select::make('estado_civil')
                    ->options([
                        'Soltero' => 'Soltero',
                        'Casado' => 'Casado',
                        'Divorciado' => 'Divorciado',
                        'Viudo' => 'Viudo',
                    ]),
                Forms\Components\TextInput::make('twitter')
                    ->maxLength(255),
                Forms\Components\Select::make('pais_id')
                    ->relationship('pais', 'nombre')
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('estado_id', null))
                    ->afterStateUpdated(fn (callable $set) => $set('ciudad_id', null))
                    ->afterStateUpdated(fn (callable $set) => $set('municipio_id', null)),
                Forms\Components\Select::make('estado_id')
                    ->options(fn (Get $get): Collection => Estado::where('pais_id', $get('pais_id'))->pluck('nombre', 'id'))
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('ciudad_id', null))
                    ->afterStateUpdated(fn (callable $set) => $set('municipio_id', null)),
                Forms\Components\Select::make('ciudad_id')
                    ->options(fn (Get $get): Collection => Ciudad::where('estado_id', $get('estado_id'))->pluck('nombre', 'id'))
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('municipio_id', null)),
                Forms\Components\Select::make('municipio_id')
                    ->options(fn (Get $get): Collection => Municipio::where('estado_id', $get('estado_id'))->pluck('nombre', 'id'))
                    ->searchable()
                    ->preload()
                    ->reactive(),
                Forms\Components\Select::make('universidad_id')
                    ->relationship('universidad', 'nombre')
                    ->searchable()
                    ->preload(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('cedula')
                    ->searchable(),
                Tables\Columns\TextColumn::make('primer_nombre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('primer_apellido')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pais.nombre')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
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
            'index' => Pages\ManageEstudiantes::route('/'),
        ];
    }
}
