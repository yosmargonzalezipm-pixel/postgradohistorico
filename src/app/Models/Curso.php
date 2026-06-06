<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';
    public $timestamps = false;
    protected $fillable = ['codigo', 'nombre', 'uc', 'observacion', 'sede_id'];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}
