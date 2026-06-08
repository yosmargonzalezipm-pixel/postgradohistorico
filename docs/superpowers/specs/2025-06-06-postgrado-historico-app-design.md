# Postgrado Histórico - Aplicación Web Containerizada

## Fecha
2025-06-06

## Resumen
Aplicación web containerizada para administrar el historial de postgrado del IPMAT Maturín. Permite CRUD de 14 tablas, importación CSV, control de usuarios, administración de BD vía phpMyAdmin, y generación de reportes.

## Stack Tecnológico
- **Backend:** Laravel 11 (PHP 8.2 FPM + Nginx)
- **Panel Admin:** Filament PHP 3.x con Tailwind CSS
- **Base de Datos:** MySQL 8.0
- **Administración BD:** phpMyAdmin
- **Contenedores:** Docker + docker-compose

## Arquitectura Docker

### Servicios

| Servicio | Imagen | Puerto Host |
|---|---|---|
| `laravel` | PHP 8.2 FPM + Nginx Alpine | 8084:80 |
| `mysql` | MySQL 8.0 | 3306 (interno) |
| `phpmyadmin` | phpMyAdmin latest | 8083:80 |

### Volúmenes
- `mysql_data` — datos persistentes de MySQL
- `./src` — bind mount para la app Laravel

### Red
Red interna `postgrado-net` para comunicación entre servicios.

### Flujo de Inicio
1. MySQL arranca y ejecuta `BD_historico_postgrado.sql` desde `/docker-entrypoint-initdb.d/`
2. Laravel corre migraciones y seeders para cargar datos complementarios
3. phpMyAdmin se conecta a MySQL vía variable `PMA_HOST=mysql`

## Modelo de Datos (14 tablas)

### Catálogos Geográficos
- `pais` (id, codigo, nombre)
- `estados` (id, pais_id, codigo, nombre) → FK: pais
- `ciudades` (id, estado_id, codigo, nombre) → FK: estado
- `municipios` (id, estado_id, codigo, nombre) → FK: estado

### Catálogos Institucionales
- `sede` (id, codigo, nombre)
- `programa` (id, codigo, nombre) — Maestría, Especialización, Doctorado
- `promociones` (id, sede_id, nombre, fechapromocion) → FK: sede
- `cursos` (id, codigo, nombre, uc, observacion, sede_id) → FK: sede
- `especialidad` (id, programa_id, sede_id, codigo, nombre) → FK: programa, sede
- `lapso` (id, codigo, activo, sede_id) → FK: sede
- `universidades` (id, codigo, nombre, ubicacion, siglas, dependencia)

### Transaccionales
- `estudiante` (id, cedula, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, nacionalidad, fecha_nacimiento, sexo, direccion, telefono_movil, telefono_local, email, salf, password, estado_civil, pais_id, estado_id, ciudad_id, municipio_id, twitter, universidad_id) → FK: pais, estado, ciudad, municipio, universidad
- `hist_egresado` (id, estudiante_id, promocion_id, indice, posicion_gen, total_gen, posicion_esp, total_esp) → FK: estudiante, promocion
- `hist_matri` (id, estudiante_id, lapso_id, curso_id, programa_id, sede_id, especialidad_id, nota, uc) → FK: estudiante, lapso, curso, programa, sede, especialidad. **Nota:** Corregir coma extra en `uc` del SQL original.

## Estructura Laravel

### Migraciones
Una migración por tabla, en orden correcto para FK. Seeder `SqlSeeder` que ejecuta los INSERTs del SQL original.

### Models (Eloquent)
Todos con `$fillable`, `$casts`, relaciones definidas. Ejemplo:
- `Estudiante::belongsTo(Pais::class, Universide::class, etc)`
- `Estudiante::hasMany(HistEgresado::class, HistMatri::class)`

### Filament Resources (14)
Cada tabla tiene un Resource con:
- Listado: columnas sortables, búsqueda global, filtros por FK
- Formulario: selects anidados (País → Estado → Ciudad), validación
- Relaciones: `Select` con `searchable()` y `optionsLimit`

Agrupación en sidebar del panel:
1. **Catálogos** — País, Estados, Ciudades, Municipios, Sedes, Programas
2. **Académico** — Cursos, Especialidades, Lapsos, Promociones, Universidades
3. **Estudiantes** — Estudiante, Historial Egresado, Historial Matrícula

## Autenticación y Roles

- Filament Shield para RBAC
- Roles: `Admin` (full CRUD), `Editor` (CRUD sin delete), `Viewer` (solo lectura + reportes)
- Login vía Filament estándar (email + password)
- Seeder crea usuario admin por defecto

## Importación CSV

- Página `/admin/csv-import`
- Selector de tabla destino (solo las 14 tablas)
- Upload → mapeo de columnas (autodetect por nombre) → preview → import
- Transacción con rollback en error
- Log de resultados

## Reportes

- Dashboard con widgets: total estudiantes, índice promedio, distribución por especialidad/sede
- Export nativo de Filament (CSV, Excel, XLS) en cada Resource
- Reportes PDF descargables (tablas completas con filtros aplicados)

## phpMyAdmin

- URL: `http://localhost:8083`
- Login: `postgrado` / `secret`
- Límite upload: 64MB para imports grandes

## Archivos del Proyecto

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
│   │   ├── Filament/Resources/
│   │   └── Http/Controllers/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── resources/views/
│   └── routes/
└── docs/superpowers/specs/
    └── 2025-06-06-postgrado-historico-app-design.md
```

## Pendientes y Notas

- El SQL original tiene una coma extra en `hist_matri` (`uc` → `NOT NULL,`) que debe corregirse
- phpMyAdmin usa `UPLOAD_LIMIT=64M` para imports grandes
- Se debe verificar `docker-compose` en el sistema antes de arrancar
