<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class CsvImportPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = "heroicon-o-arrow-up-tray";
    protected static ?string $navigationGroup = "Herramientas";
    protected static ?string $title = "Importar CSV";
    protected static string $view = "filament.pages.csv-import";

    public ?array $data = [];
    public array $tables = [];
    public array $previewData = [];
    public ?string $selectedTable = null;
    public array $dbColumns = [];
    public array $csvColumns = [];
    public array $mapping = [];

    public function mount(): void
    {
        $this->tables = [
            "pais" => "País",
            "estados" => "Estados",
            "ciudades" => "Ciudades",
            "municipios" => "Municipios",
            "sede" => "Sede",
            "programa" => "Programa",
            "promociones" => "Promociones",
            "cursos" => "Cursos",
            "especialidad" => "Especialidad",
            "lapso" => "Lapso",
            "universidades" => "Universidades",
            "estudiante" => "Estudiante",
            "hist_egresado" => "Historial Egresado",
            "hist_matri" => "Historial Matrícula",
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make("table")
                    ->label("Tabla destino")
                    ->options($this->tables)
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state) {
                        $this->selectedTable = $state;
                        if ($state) {
                            $columns = DB::select("SHOW COLUMNS FROM {$state}");
                            $this->dbColumns = array_map(fn($c) => $c->Field, $columns);
                        }
                    }),
                FileUpload::make("csv_file")
                    ->label("Archivo CSV")
                    ->acceptedFileTypes(["text/csv", "text/plain", "application/vnd.ms-excel"])
                    ->maxSize(10240)
                    ->required(),
            ]);
    }

    public function import(): void
    {
        $data = $this->form->getState();
        $table = $data["table"];
        $file = $data["csv_file"];

        $filePath = storage_path("app/" . $file);

        try {
            $csv = Reader::createFromPath($filePath, "r");
            $csv->setHeaderOffset(0);

            $records = $csv->getRecords();

            $count = 0;
            DB::beginTransaction();
            foreach ($records as $record) {
                DB::table($table)->insert($record);
                $count++;
            }
            DB::commit();

            Notification::make()
                ->success()
                ->title("Importación completada")
                ->body("Se importaron {$count} registros en {$this->tables[$table]}")
                ->send();
        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()
                ->danger()
                ->title("Error de importación")
                ->body($e->getMessage())
                ->send();
        }
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }
}
