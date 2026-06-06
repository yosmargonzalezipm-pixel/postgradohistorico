<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Universidades extends Model
{
    protected $table = 'universidades';
    public $timestamps = false;
    protected $fillable = ['codigo', 'nombre', 'ubicacion', 'siglas', 'dependencia'];
}
