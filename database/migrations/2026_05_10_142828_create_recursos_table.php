<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recursos', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | SERVICIO
            |--------------------------------------------------------------------------
            */

            $table->foreignId('servicio_id')
                    ->constrained('servicios');

            /*
            |--------------------------------------------------------------------------
            | DATOS GENERALES
            |--------------------------------------------------------------------------
            */

            $table->string('codigo')
                    ->unique();

            $table->string('nombre');

            /*
            |--------------------------------------------------------------------------
            | TIPO
            |--------------------------------------------------------------------------
            */

            $table->enum('tipo', [

                'EQUIPO',
                'INFRAESTRUCTURA'

            ]);

            /*
            |--------------------------------------------------------------------------
            | DESCRIPCIÓN
            |--------------------------------------------------------------------------
            */

            $table->text('descripcion')
                    ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ESTADO
            |--------------------------------------------------------------------------
            */

            $table->enum('estado', [

                'ACTIVO',
                'INACTIVO'

            ])->default('ACTIVO');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recursos');
    }
};