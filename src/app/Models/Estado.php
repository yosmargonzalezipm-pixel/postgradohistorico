<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'estados';
    public $timestamps = false;
    protected $fillable = ['pais_id', 'codigo', 'nombre'];

    public function pais()
    {
        return $this->belongsTo(Pais::class);
    }

    public function ciudades()
    {
        return $this->hasMany(Ciudad::class, 'estado_id');
    }

    public function municipios()
    {
        return $this->hasMany(Municipio::class, 'estado_id');
    }
}
