<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $table = 'especialidad';
    public $timestamps = false;
    protected $fillable = ['programa_id', 'sede_id', 'codigo', 'nombre'];

    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}
