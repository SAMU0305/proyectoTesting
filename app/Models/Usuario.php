<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $fillable = [
        'rut',
        'nombres',
        'apellidos',
        'fecha_nacimiento',
        'direccion',
        'ciudad',
        'telefono',
        'email',
        'estado_civil',
        'comentarios'
    ];
}
