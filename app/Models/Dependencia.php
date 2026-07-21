<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dependencia extends Model
{
    protected $table = 'dependencias';
    protected $fillable = ['nombre', 'siglas', 'descripcion'];

    public function direcciones()
    {
        return $this->hasMany(Direccion::class);
    }
}
