<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Servicio;
use App\Models\Prestacion;

class Recurso extends Model
{
    protected $table = 'recursos';

    protected $fillable = [

        'servicio_id',

        'codigo',
        'nombre',
        'descripcion',

        'estado'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    /*
    |--------------------------------------------------------------------------
    | MUCHAS PRESTACIONES
    |--------------------------------------------------------------------------
    */

    public function prestaciones()
    {
        return $this->belongsToMany(

            Prestacion::class,

            'recurso_prestacion',

            'recurso_id',

            'prestacion_id'

        );
    }
}