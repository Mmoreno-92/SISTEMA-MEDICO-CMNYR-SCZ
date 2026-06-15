<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    use HasFactory;

    protected $fillable = [

        'carnet',

        'nombres',

        'apellido_paterno',

        'apellido_materno',

        'estado_civil',

        'tipo_personal',

        'especialidad',

        'telefono',

        'direccion',

        'activo'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function servicios()
    {
        return $this->belongsToMany(

            Servicio::class,

            'personal_servicio'

        );
    }
}