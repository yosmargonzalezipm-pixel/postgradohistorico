<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistEgresado extends Model
{
    protected $table = 'hist_egresado';
    public $timestamps = false;
    protected $fillable = [
        'estudiante_id', 'promocion_id', 'indice', 'posicion_gen',
        'total_gen', 'posicion_esp', 'total_esp',
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function promocion()
    {
        return $this->belongsTo(Promocione::class);
    }
}
