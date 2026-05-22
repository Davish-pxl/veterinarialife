<?php

namespace App\Models;

// IMPORTAR MODELO DE LARAVEL
use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{

    // CAMPOS QUE SE PUEDEN GUARDAR EN LA BASE DE DATOS
    protected $fillable = [
        'nombre',
        'especie',
        'raza',
        'edad'
    ];
}