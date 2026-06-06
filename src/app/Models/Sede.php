<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    protected $table = 'sede';
    public $timestamps = false;
    protected $fillable = ['codigo', 'nombre'];

    public function promociones()
    {
        return $this->hasMany(Promocione::class, 'sede_id');
    }

    public function cursos()
    {
        return $this->hasMany(Curso::class, 'sede_id');
    }

    public function especialidades()
    {
        return $this->hasMany(Especialidad::class, 'sede_id');
    }

    public function lapsos()
    {
        return $this->hasMany(Lapso::class, 'sede_id');
    }
}
