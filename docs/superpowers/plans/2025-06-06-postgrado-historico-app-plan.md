# Postgrado Histórico - Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Containerized Laravel + Filament web app for historical postgraduate degree management at IPMAT Maturín.

**Architecture:** Docker stack (MySQL + Laravel + phpMyAdmin) with Filament admin panel providing CRUD, CSV import, role-based access, and report generation for 14 database tables.

**Tech Stack:** Laravel 11, PHP 8.2, MySQL 8.0, Filament 3.x, Tailwind CSS, Docker

---

## File Structure

```
/home/yosmar/Documentos/proyectos/postgradohistorico/
├── docker-compose.yml
├── Dockerfile
├── nginx/
│   └── default.conf
├── BD_historico_postgrado.sql
├── src/
│   ├── app/
│   │   ├── Models/
│   │   │   ├── Pais.php
│   │   │   ├── Estado.php
│   │   │   ├── Ciudad.php
│   │   │   ├── Municipio.php
│   │   │   ├── Sede.php
│   │   │   ├── Programa.php
│   │   │   ├── Promocione.php
│   │   │   ├── Curso.php
│   │   │   ├── Especialidad.php
│   │   │   ├── Lapso.php
│   │   │   ├── Universidades.php
│   │   │   ├── Estudiante.php
│   │   │   ├── HistEgresado.php
│   │   │   └── HistMatri.php
│   │   ├── Filament/
│   │   │   ├── Resources/
│   │   │   └── Pages/
│   │   │       └── CsvImportPage.php
│   │   ├── Livewire/
│   │   │   └── CsvImport.php
│   │   └── Http/
│   │       └── Controllers/
│   ├── database/
│   │   ├── migrations/
│   │   │   ├── 2025_06_06_000001_create_pais_table.php
│   │   │   ├── 2025_06_06_000002_create_estados_table.php
│   │   │   ├── 2025_06_06_000003_create_ciudades_table.php
│   │   │   ├── 2025_06_06_000004_create_municipios_table.php
│   │   │   ├── 2025_06_06_000005_create_sedes_table.php
│   │   │   ├── 2025_06_06_000006_create_programas_table.php
│   │   │   ├── 2025_06_06_000007_create_promociones_table.php
│   │   │   ├── 2025_06_06_000008_create_cursos_table.php
│   │   │   ├── 2025_06_06_000009_create_especialidads_table.php
│   │   │   ├── 2025_06_06_000010_create_lapsos_table.php
│   │   │   ├── 2025_06_06_000011_create_universidades_table.php
│   │   │   ├── 2025_06_06_000012_create_estudiantes_table.php
│   │   │   ├── 2025_06_06_000013_create_hist_egresados_table.php
│   │   │   └── 2025_06_06_000014_create_hist_matris_table.php
│   │   └── seeders/
│   │       ├── DatabaseSeeder.php
│   │       └── SqlSeeder.php
│   └── routes/
│       └── filament.php (auto)
└── docs/superpowers/plans/
    └── 2025-06-06-postgrado-historico-app-plan.md
```

---

### Task 1: Docker Configuration

**Files:**
- Create: `/home/yosmar/Documentos/proyectos/postgradohistorico/docker-compose.yml`
- Create: `/home/yosmar/Documentos/proyectos/postgradohistorico/Dockerfile`
- Create: `/home/yosmar/Documentos/proyectos/postgradohistorico/nginx/default.conf`

- [ ] **Step 1: Create docker-compose.yml**

```yaml
# docker-compose.yml
services:
  mysql:
    image: mysql:8.0
    container_name: postgrado_mysql
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: postgrado
      MYSQL_USER: postgrado
      MYSQL_PASSWORD: secret
      MYSQL_ROOT_PASSWORD: root_secret
    ports:
      - "3306:3306"
    volumes:
      - mysql_data:/var/lib/mysql
      - ./BD_historico_postgrado.sql:/docker-entrypoint-initdb.d/BD_historico_postgrado.sql
    networks:
      - postgrado-net

  phpmyadmin:
    image: phpmyadmin:latest
    container_name: postgrado_phpmyadmin
    restart: unless-stopped
    ports:
      - "8083:80"
    environment:
      PMA_HOST: mysql
      UPLOAD_LIMIT: 64M
    depends_on:
      - mysql
    networks:
      - postgrado-net

  laravel:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: postgrado_laravel
    restart: unless-stopped
    ports:
      - "8084:80"
    volumes:
      - ./src:/var/www
    depends_on:
      - mysql
    networks:
      - postgrado-net

volumes:
  mysql_data:

networks:
  postgrado-net:
    driver: bridge
```

- [ ] **Step 2: Create Dockerfile**

```dockerfile
# Dockerfile
FROM php:8.2-fpm-alpine AS builder

RUN apk add --no-cache \
    curl \
    zip \
    unzip \
    libzip-dev \
    oniguruma-dev \
    && docker-php-ext-install pdo_mysql zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY src/composer.json src/composer.lock* ./
RUN composer install --no-interaction --no-progress --no-scripts --prefer-dist

FROM nginx:stable-alpine AS nginx

COPY --from=builder /var/www /var/www
COPY nginx/default.conf /etc/nginx/conf.d/default.conf

WORKDIR /var/www

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
```

- [ ] **Step 3: Create nginx/default.conf**

```nginx
# nginx/default.conf
server {
    listen 80;
    index index.php;
    server_name localhost;
    root /var/www/public;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

- [ ] **Step 4: Verify Docker config**

Run: `docker compose config`
Expected: No errors, yaml is valid.

- [ ] **Step 5: Initial commit**

```bash
git add docker-compose.yml Dockerfile nginx/
git commit -m "feat: add docker configuration for mysql, phpmyadmin, and laravel"
```

---

### Task 2: Laravel Project Scaffolding

**Files:**
- Create: Laravel project inside `src/` (via composer)
- Modify: `/home/yosmar/Documentos/proyectos/postgradohistorico/src/.env`

- [ ] **Step 1: Create Laravel project**

```bash
docker run --rm -v "/home/yosmar/Documentos/proyectos/postgradohistorico/src:/app" composer create-project laravel/laravel:^11.0 tmp && cp -r tmp/* src/ && rm -rf tmp
```

- [ ] **Step 2: Configure .env for Docker**

Edit `/home/yosmar/Documentos/proyectos/postgradohistorico/src/.env`:

```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=postgrado
DB_USERNAME=postgrado
DB_PASSWORD=secret
```

- [ ] **Step 3: Build and test Laravel boots**

```bash
docker compose up -d --build
docker compose exec laravel php artisan --version
```

Expected: `Laravel Framework 11.x`

- [ ] **Step 4: Install Filament admin panel**

```bash
docker compose exec laravel composer require filament/filament:"^3.2" -W
docker compose exec laravel php artisan filament:install --panels
```

- [ ] **Step 5: Install Filament Shield for roles**

```bash
docker compose exec laravel composer require bezhansalleh/filament-shield
docker compose exec laravel php artisan vendor:publish --provider="BezhanSalleh\FilamentShield\FilamentShieldServiceProvider"
```

- [ ] **Step 6: Commit**

```bash
git add src/
git commit -m "feat: scaffold laravel 11 with filament and shield"
```

---

### Task 3: Database Migrations (14 tables)

**Files:**
- Create: 14 migration files in `src/database/migrations/`

- [ ] **Step 1: Create migration for pais table**

`src/database/migrations/2025_06_06_000001_create_pais_table.php`:

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pais', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20);
            $table->string('nombre', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pais');
    }
};
```

- [ ] **Step 2: Create migration for estados table**

`src/database/migrations/2025_06_06_000002_create_estados_table.php`:

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pais_id')->nullable()->constrained('pais')->nullOnDelete();
            $table->string('codigo', 20);
            $table->string('nombre', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estados');
    }
};
```

- [ ] **Step 3: Create migration for ciudades table**

```php
// 2025_06_06_000003_create_ciudades_table.php
Schema::create('ciudades', function (Blueprint $table) {
    $table->id();
    $table->foreignId('estado_id')->nullable()->constrained('estados')->nullOnDelete();
    $table->string('codigo', 20);
    $table->string('nombre', 250);
});
```

- [ ] **Step 4: Create migration for municipios table**

```php
// 2025_06_06_000004_create_municipios_table.php
Schema::create('municipios', function (Blueprint $table) {
    $table->id();
    $table->foreignId('estado_id')->nullable()->constrained('estados')->nullOnDelete();
    $table->string('codigo', 20);
    $table->string('nombre', 255);
});
```

- [ ] **Step 5: Create migration for sede table**

```php
// 2025_06_06_000005_create_sedes_table.php
Schema::create('sede', function (Blueprint $table) {
    $table->id();
    $table->string('codigo', 20);
    $table->string('nombre', 50);
});
```

- [ ] **Step 6: Create migration for programa table**

```php
// 2025_06_06_000006_create_programas_table.php
Schema::create('programa', function (Blueprint $table) {
    $table->id();
    $table->string('codigo', 15);
    $table->string('nombre', 50);
});
```

- [ ] **Step 7: Create migration for promociones table**

```php
// 2025_06_06_000007_create_promociones_table.php
Schema::create('promociones', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
    $table->string('nombre', 80);
    $table->date('fechapromocion');
});
```

- [ ] **Step 8: Create migration for cursos table**

```php
// 2025_06_06_000008_create_cursos_table.php
Schema::create('cursos', function (Blueprint $table) {
    $table->id();
    $table->string('codigo', 30);
    $table->string('nombre', 255);
    $table->integer('uc');
    $table->longText('observacion')->nullable();
    $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
});
```

- [ ] **Step 9: Create migration for especialidad table**

```php
// 2025_06_06_000009_create_especialidads_table.php
Schema::create('especialidad', function (Blueprint $table) {
    $table->id();
    $table->foreignId('programa_id')->nullable()->constrained('programa')->nullOnDelete();
    $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
    $table->string('codigo', 20);
    $table->string('nombre', 255);
});
```

- [ ] **Step 10: Create migration for lapso table**

```php
// 2025_06_06_000010_create_lapsos_table.php
Schema::create('lapso', function (Blueprint $table) {
    $table->id();
    $table->string('codigo', 20);
    $table->boolean('activo')->nullable();
    $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
});
```

- [ ] **Step 11: Create migration for universidades table**

```php
// 2025_06_06_000011_create_universidades_table.php
Schema::create('universidades', function (Blueprint $table) {
    $table->id();
    $table->string('codigo', 20);
    $table->string('nombre', 100);
    $table->string('ubicacion', 100);
    $table->string('siglas', 10)->nullable();
    $table->string('dependencia', 20)->nullable();
});
```

- [ ] **Step 12: Create migration for estudiante table**

```php
// 2025_06_06_000012_create_estudiantes_table.php
Schema::create('estudiante', function (Blueprint $table) {
    $table->id();
    $table->string('cedula', 8);
    $table->string('primer_nombre', 50);
    $table->string('segundo_nombre', 50)->nullable();
    $table->string('primer_apellido', 50);
    $table->string('segundo_apellido', 50)->nullable();
    $table->string('nacionalidad', 50);
    $table->date('fecha_nacimiento');
    $table->string('sexo', 20);
    $table->longText('direccion')->nullable();
    $table->string('telefono_movil', 12)->nullable();
    $table->string('telefono_local', 12)->nullable();
    $table->string('email', 255);
    $table->string('salf', 255)->nullable();
    $table->string('password', 255)->nullable();
    $table->string('estado_civil', 20);
    $table->foreignId('pais_id')->nullable()->constrained('pais')->nullOnDelete();
    $table->foreignId('estado_id')->nullable()->constrained('estados')->nullOnDelete();
    $table->foreignId('ciudad_id')->nullable()->constrained('ciudades')->nullOnDelete();
    $table->foreignId('municipio_id')->nullable()->constrained('municipios')->nullOnDelete();
    $table->string('twitter', 20)->nullable();
    $table->foreignId('universidad_id')->nullable()->constrained('universidades')->nullOnDelete();
});
```

- [ ] **Step 13: Create migration for hist_egresado table**

```php
// 2025_06_06_000013_create_hist_egresados_table.php
Schema::create('hist_egresado', function (Blueprint $table) {
    $table->id();
    $table->foreignId('estudiante_id')->nullable()->constrained('estudiante')->nullOnDelete();
    $table->foreignId('promocion_id')->nullable()->constrained('promociones')->nullOnDelete();
    $table->double('indice')->nullable();
    $table->integer('posicion_gen')->nullable();
    $table->integer('total_gen')->nullable();
    $table->integer('posicion_esp')->nullable();
    $table->integer('total_esp')->nullable();
});
```

- [ ] **Step 14: Create migration for hist_matri table** (with fixed syntax)

```php
// 2025_06_06_000014_create_hist_matris_table.php
Schema::create('hist_matri', function (Blueprint $table) {
    $table->id();
    $table->foreignId('estudiante_id')->nullable()->constrained('estudiante')->nullOnDelete();
    $table->foreignId('lapso_id')->nullable()->constrained('lapso')->nullOnDelete();
    $table->foreignId('curso_id')->nullable()->constrained('cursos')->nullOnDelete();
    $table->foreignId('programa_id')->nullable()->constrained('programa')->nullOnDelete();
    $table->foreignId('sede_id')->nullable()->constrained('sede')->nullOnDelete();
    $table->foreignId('especialidad_id')->nullable()->constrained('especialidad')->nullOnDelete();
    $table->integer('nota');
    $table->integer('uc');
});
```

- [ ] **Step 15: Run migrations to verify**

```bash
docker compose exec laravel php artisan migrate:fresh
```

Expected: All 14 tables created, no errors.

- [ ] **Step 16: Commit**

```bash
git add src/database/migrations/
git commit -m "feat: add all 14 database migrations"
```

---

### Task 4: Seeder for Original SQL Data

**Files:**
- Create: `src/database/seeders/SqlSeeder.php`
- Modify: `src/database/seeders/DatabaseSeeder.php`

- [ ] **Step 1: Create SqlSeeder**

`src/database/seeders/SqlSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SqlSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = base_path('../BD_historico_postgrado.sql');
        $sql = file_get_contents($sqlPath);

        // Remove CREATE TABLE statements (migrations handle structure)
        $sql = preg_replace('/CREATE TABLE.*?;/s', '', $sql);

        // Remove comments and SET statements
        $lines = explode("\n", $sql);
        $filtered = array_filter($lines, function ($line) {
            $line = trim($line);
            return !str_starts_with($line, '--')
                && !str_starts_with($line, '#')
                && !str_starts_with($line, '/*')
                && !str_starts_with($line, 'SET')
                && !empty($line);
        });

        $cleanSql = implode("\n", $filtered);

        // Split by INSERT statements and execute
        $statements = explode(';', $cleanSql);
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement) && str_starts_with(strtoupper($statement), 'INSERT')) {
                DB::unprepared($statement . ';');
            }
        }
    }
}
```

- [ ] **Step 2: Update DatabaseSeeder**

`src/database/seeders/DatabaseSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SqlSeeder::class,
        ]);
    }
}
```

- [ ] **Step 3: Run seeder**

```bash
docker compose exec laravel php artisan db:seed
```

Expected: Data inserted successfully.

- [ ] **Step 4: Commit**

```bash
git add src/database/seeders/
git commit -m "feat: add sql data seeder"
```

---

### Task 5: Eloquent Models (14 models)

**Files:**
- Create: 14 model files in `src/app/Models/`

- [ ] **Step 1: Create Pais model**

`src/app/Models/Pais.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pais extends Model
{
    public $timestamps = false;
    protected $fillable = ['codigo', 'nombre'];

    public function estados()
    {
        return $this->hasMany(Estado::class);
    }
}
```

- [ ] **Step 2: Create Estado model**

`src/app/Models/Estado.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    public $timestamps = false;
    protected $fillable = ['pais_id', 'codigo', 'nombre'];

    public function pais()
    {
        return $this->belongsTo(Pais::class);
    }

    public function ciudades()
    {
        return $this->hasMany(Ciudad::class);
    }

    public function municipios()
    {
        return $this->hasMany(Municipio::class);
    }
}
```

- [ ] **Step 3: Create remaining models**

Ciudad, Municipio, Sede, Programa, Promocione, Curso, Especialidad, Lapso, Universidades, Estudiante, HistEgresado, HistMatri — following same pattern with `$timestamps = false` and proper relationships.

- [ ] **Step 4: Commit**

```bash
git add src/app/Models/
git commit -m "feat: add all eloquent models with relationships"
```

---

### Task 6: Filament Panel Configuration

**Files:**
- Modify: `src/app/Providers/Filament/AdminPanelProvider.php`

- [ ] **Step 1: Configure AdminPanelProvider**

Edit `src/app/Providers/Filament/AdminPanelProvider.php`:

```php
public function panel(Panel $panel): Panel
{
    return $panel
        ->default()
        ->id('admin')
        ->path('admin')
        ->login()
        ->colors([
            'primary' => Color::Indigo,
        ])
        ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
        ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
        ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
        ->middleware([
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            AuthenticateSession::class,
            ShareErrorsFromSession::class,
            VerifyCsrfToken::class,
            SubstituteBindings::class,
            DisableBladeIconComponents::class,
            DispatchServingFilamentEvent::class,
        ])
        ->authMiddleware([
            Authenticate::class,
        ]);
}
```

- [ ] **Step 2: Install Filament Shield and publish config**

```bash
docker compose exec laravel php artisan shield:install
docker compose exec laravel php artisan migrate
```

- [ ] **Step 3: Commit**

```bash
git add src/
git commit -m "feat: configure filament admin panel with shield"
```

---

### Task 7: Filament Resources - Catalog Tables (Part 1)

**Files:**
- Create: `src/app/Filament/Resources/PaisResource.php`
- Create: `src/app/Filament/Resources/EstadoResource.php`
- Create: `src/app/Filament/Resources/CiudadResource.php`
- Create: `src/app/Filament/Resources/MunicipioResource.php`
- Create: `src/app/Filament/Resources/SedeResource.php`
- Create: `src/app/Filament/Resources/ProgramaResource.php`

- [ ] **Step 1: Create PaisResource**

`src/app/Filament/Resources/PaisResource.php`:

```php
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaisResource\Pages;
use App\Models\Pais;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaisResource extends Resource
{
    protected static ?string $model = Pais::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?string $navigationGroup = 'Catálogos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('codigo')
                    ->required()
                    ->maxLength(20),
                Forms\Components\TextInput::make('nombre')
                    ->required()
                    ->maxLength(50),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('codigo')->searchable(),
                Tables\Columns\TextColumn::make('nombre')->searchable(),
            ])
            ->filters([])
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
            'index' => Pages\ListPais::route('/'),
            'create' => Pages\CreatePais::route('/create'),
            'edit' => Pages\EditPais::route('/{record}/edit'),
        ];
    }
}
```

- [ ] **Step 2: Create remaining catalog resources**

EstadoResource, CiudadResource, MunicipioResource, SedeResource, ProgramaResource — following the same pattern with proper form fields.

- [ ] **Step 3: Commit**

```bash
git add src/app/Filament/Resources/
git commit -m "feat: add filament resources for catalog tables"
```

---

### Task 8: Filament Resources - Academic Tables (Part 2)

**Files:**
- Create: `src/app/Filament/Resources/CursoResource.php`
- Create: `src/app/Filament/Resources/EspecialidadResource.php`
- Create: `src/app/Filament/Resources/LapsoResource.php`
- Create: `src/app/Filament/Resources/PromocioneResource.php`
- Create: `src/app/Filament/Resources/UniversidadesResource.php`

- [ ] **Step 1: Create CursoResource with sede select**

```php
// CursoResource form fields:
Forms\Components\TextInput::make('codigo')->required()->maxLength(30),
Forms\Components\TextInput::make('nombre')->required()->maxLength(255),
Forms\Components\TextInput::make('uc')->required()->numeric(),
Forms\Components\Textarea::make('observacion'),
Forms\Components\Select::make('sede_id')
    ->relationship('sede', 'nombre')
    ->searchable()
    ->preload(),
```

- [ ] **Step 2: Create remaining academic resources**

With proper foreign key selects (sede, programa).

- [ ] **Step 3: Commit**

```bash
git add src/app/Filament/Resources/
git commit -m "feat: add filament resources for academic tables"
```

---

### Task 9: Filament Resources - Student Tables (Part 3)

**Files:**
- Create: `src/app/Filament/Resources/EstudianteResource.php`
- Create: `src/app/Filament/Resources/HistEgresadoResource.php`
- Create: `src/app/Filament/Resources/HistMatriResource.php`

- [ ] **Step 1: Create EstudianteResource**

Key form fields with dependent selects:

```php
Forms\Components\Select::make('pais_id')
    ->relationship('pais', 'nombre')
    ->searchable()
    ->preload()
    ->reactive()
    ->afterStateUpdated(fn (callable $set) => $set('estado_id', null)),
Forms\Components\Select::make('estado_id')
    ->relationship('estado', 'nombre')
    ->searchable()
    ->preload()
    ->reactive()
    ->afterStateUpdated(fn (callable $set) => $set('ciudad_id', null)),
Forms\Components\Select::make('ciudad_id')
    ->relationship('ciudad', 'nombre')
    ->searchable()
    ->preload(),
```

- [ ] **Step 2: Create HistEgresadoResource and HistMatriResource**

With proper FK selects.

- [ ] **Step 3: Commit**

```bash
git add src/app/Filament/Resources/
git commit -m "feat: add filament resources for student tables"
```

---

### Task 10: Filament Shield Roles & Permissions

**Files:**
- Create: roles seeder

- [ ] **Step 1: Publish Shield config and run setup**

```bash
docker compose exec laravel php artisan shield:setup
docker compose exec laravel php artisan shield:generate
```

- [ ] **Step 2: Create admin user seeder**

```bash
docker compose exec laravel php artisan make:seeder AdminUserSeeder
```

`src/database/seeders/AdminUserSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@postgrado.local',
            'password' => bcrypt('admin123'),
        ]);

        $user->assignRole('super_admin');
    }
}
```

- [ ] **Step 3: Commit**

```bash
git add src/database/seeders/AdminUserSeeder.php
git commit -m "feat: add admin user seeder with shield roles"
```

---

### Task 11: CSV Import Page

**Files:**
- Create: `src/app/Filament/Pages/CsvImportPage.php`
- Create: `src/app/Livewire/CsvImport.php` (if needed)

- [ ] **Step 1: Create Filament Page for CSV Import**

`src/app/Filament/Pages/CsvImportPage.php`:

```php
<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use Illuminate\Http\UploadedFile;

class CsvImportPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static ?string $navigationGroup = 'Herramientas';
    protected static string $view = 'filament.pages.csv-import';

    public ?array $data = [];
    public array $tables = [];
    public array $columns = [];
    public array $preview = [];
    public ?string $selectedTable = null;
    public ?UploadedFile $csvFile = null;
    public array $mapping = [];

    public function mount(): void
    {
        $this->tables = [
            'pais' => 'País',
            'estados' => 'Estados',
            'ciudades' => 'Ciudades',
            'municipios' => 'Municipios',
            'sede' => 'Sede',
            'programa' => 'Programa',
            'promociones' => 'Promociones',
            'cursos' => 'Cursos',
            'especialidad' => 'Especialidad',
            'lapso' => 'Lapso',
            'universidades' => 'Universidades',
            'estudiante' => 'Estudiante',
            'hist_egresado' => 'Historial Egresado',
            'hist_matri' => 'Historial Matrícula',
        ];
    }

    public function import(): void
    {
        // Validate, parse CSV, map columns, insert in transaction
        // Show success/error notification
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }
}
```

- [ ] **Step 2: Create view for CSV import**

`src/resources/views/filament/pages/csv-import.blade.php`:

```blade
<x-filament-panels::page>
    <form wire:submit="import">
        {{ $this->form }}
    </form>
</x-filament-panels::page>
```

- [ ] **Step 3: Commit**

```bash
git add src/app/Filament/Pages/ src/resources/views/filament/
git commit -m "feat: add csv import page"
```

---

### Task 12: Reports Dashboard

**Files:**
- Create: `src/app/Filament/Widgets/StatsOverviewWidget.php`
- Create: `src/app/Filament/Widgets/EstudianteChartWidget.php`

- [ ] **Step 1: Create dashboard widgets**

`src/app/Filament/Widgets/StatsOverviewWidget.php`:

```php
<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Estudiante;
use App\Models\HistEgresado;
use App\Models\Promocione;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Estudiantes', Estudiante::count()),
            Stat::make('Total Egresados', HistEgresado::count()),
            Stat::make('Promociones', Promocione::count()),
        ];
    }
}
```

- [ ] **Step 2: Commit**

```bash
git add src/app/Filament/Widgets/
git commit -m "feat: add dashboard widgets with stats"
```

---

### Task 13: Final Integration and Testing

- [ ] **Step 1: Rebuild containers**

```bash
docker compose down -v
docker compose up -d --build
```

- [ ] **Step 2: Run migrations and seeders**

```bash
docker compose exec laravel php artisan migrate:fresh --seed
```

Expected: All tables created, all data inserted.

- [ ] **Step 3: Verify all endpoints**

```bash
curl -s -o /dev/null -w "%{http_code}" http://localhost:8084
curl -s -o /dev/null -w "%{http_code}" http://localhost:8083
```

Expected: 200 for both.

- [ ] **Step 4: Final commit**

```bash
git add .
git commit -m "feat: final integration of postgrado historico app"
```
