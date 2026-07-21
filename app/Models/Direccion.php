<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Direccion extends Model
{
    protected $table = 'direcciones';
    protected $fillable = ['nombre', 'area', 'dependencia_id', 'director_id'];

    public function dependencia()
    {
        return $this->belongsTo(Dependencia::class);
    }
    public function director()
    {
        return $this->hasOne(Director::class);
    }
}
