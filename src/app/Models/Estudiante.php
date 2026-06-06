<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiante';
    public $timestamps = false;
    protected $fillable = [
        'cedula', 'primer_nombre', 'segundo_nombre', 'primer_apellido',
        'segundo_apellido', 'nacionalidad', 'fecha_nacimiento', 'sexo',
        'direccion', 'telefono_movil', 'telefono_local', 'email', 'salf',
        'password', 'estado_civil', 'pais_id', 'estado_id', 'ciudad_id',
        'municipio_id', 'twitter', 'universidad_id',
    ];

    public function pais()
    {
        return $this->belongsTo(Pais::class);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class);
    }

    public function municipio()
    {
        return $this->belongsTo(Municipio::class);
    }

    public function universidad()
    {
        return $this->belongsTo(Universidades::class);
    }

    public function histEgresados()
    {
        return $this->hasMany(HistEgresado::class, 'estudiante_id');
    }

    public function histMatris()
    {
        return $this->hasMany(HistMatri::class, 'estudiante_id');
    }
}
