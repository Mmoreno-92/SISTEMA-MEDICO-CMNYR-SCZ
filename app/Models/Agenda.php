<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | SNAPSHOT PACIENTE
        |--------------------------------------------------------------------------
        */

        'carnet',

        'nombre_completo',

        'seguro',

        'edad',

        'sexo',

        'his',

        /*
        |--------------------------------------------------------------------------
        | RELACIONES
        |--------------------------------------------------------------------------
        */

        'paciente_id',

        'personal_id',

        'servicio_id',

        'recurso_id',

        'prestacion_id',

        /*
        |--------------------------------------------------------------------------
        | FECHA Y HORAS
        |--------------------------------------------------------------------------
        */

        'fecha_atencion',

        'hora_inicio',

        'hora_fin_programada',

        'hora_fin_real',

        /*
        |--------------------------------------------------------------------------
        | ESTADO
        |--------------------------------------------------------------------------
        */

        'estado',

        /*
        |--------------------------------------------------------------------------
        | OBSERVACIONES
        |--------------------------------------------------------------------------
        */

        'detalle',

        'observaciones'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    public function recurso()
    {
        return $this->belongsTo(Recurso::class);
    }

    public function prestacion()
    {
        return $this->belongsTo(Prestacion::class);
    }
}