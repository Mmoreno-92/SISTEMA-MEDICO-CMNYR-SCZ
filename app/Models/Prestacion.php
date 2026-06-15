<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Recurso;

class Prestacion extends Model
{
    protected $table = 'prestaciones';

    protected $fillable = [

        'codigo',
        'nombre',
        'descripcion',

        'duracion_estimada_minutos',
        'precio',
        'estado'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function recursos()
    {
        return $this->belongsToMany(

            Recurso::class,

            'recurso_prestacion',

            'prestacion_id',

            'recurso_id'

        );
    }
}