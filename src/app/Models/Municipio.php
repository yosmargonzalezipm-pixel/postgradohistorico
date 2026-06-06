<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    protected $table = 'municipios';
    public $timestamps = false;
    protected $fillable = ['estado_id', 'codigo', 'nombre'];

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }
}
