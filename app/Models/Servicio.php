<?php

namespace App\Models;
use App\Models\Recurso;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicios';

    protected $fillable = [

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

    public function recursos()
    {
        return $this->hasMany(Recurso::class);
    }
    
    

}