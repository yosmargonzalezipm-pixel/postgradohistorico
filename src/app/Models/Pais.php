<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pais extends Model
{
    protected $table = 'pais';
    public $timestamps = false;
    protected $fillable = ['codigo', 'nombre'];

    public function estados()
    {
        return $this->hasMany(Estado::class, 'pais_id');
    }
}
