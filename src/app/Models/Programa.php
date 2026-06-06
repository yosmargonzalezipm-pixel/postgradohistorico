<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    protected $table = 'programa';
    public $timestamps = false;
    protected $fillable = ['codigo', 'nombre'];

    public function especialidades()
    {
        return $this->hasMany(Especialidad::class, 'programa_id');
    }
}
