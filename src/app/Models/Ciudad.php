<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    protected $table = 'ciudades';
    public $timestamps = false;
    protected $fillable = ['estado_id', 'codigo', 'nombre'];

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }
}
