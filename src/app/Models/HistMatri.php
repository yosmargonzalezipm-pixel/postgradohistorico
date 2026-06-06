<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistMatri extends Model
{
    protected $table = 'hist_matri';
    public $timestamps = false;
    protected $fillable = [
        'estudiante_id', 'lapso_id', 'curso_id', 'programa_id',
        'sede_id', 'especialidad_id', 'nota', 'uc',
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function lapso()
    {
        return $this->belongsTo(Lapso::class);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }
}
