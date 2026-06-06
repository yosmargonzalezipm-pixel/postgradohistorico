<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapso extends Model
{
    protected $table = 'lapso';
    public $timestamps = false;
    protected $fillable = ['codigo', 'activo', 'sede_id'];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }
}
