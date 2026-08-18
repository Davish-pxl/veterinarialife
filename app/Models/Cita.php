<?php

namespace App\Models;

// IMPORTAR MODELO DE LARAVEL
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    // CAMPOS QUE SE PUEDEN GUARDAR EN LA BASE DE DATOS
    protected $fillable = [
        'mascota',
        'dueno',
        'fecha',
        'motivo'
        'doctora'
    ];
}