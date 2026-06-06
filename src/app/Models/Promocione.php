<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocione extends Model
{
    protected $table = 'promociones';
    public $timestamps = false;
    protected $fillable = ['sede_id', 'nombre', 'fechapromocion'];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}
