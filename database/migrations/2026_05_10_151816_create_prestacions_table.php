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
        Schema::create('prestaciones', function (Blueprint $table) {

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
            | DATOS
            |--------------------------------------------------------------------------
            */

            $table->string('codigo')
                    ->unique();

            $table->string('nombre');

            $table->text('descripcion')
                    ->nullable();

            /*
            |--------------------------------------------------------------------------
            | DURACIÓN
            |--------------------------------------------------------------------------
            */

            $table->integer('duracion_estimada_minutos');

            /*
            |--------------------------------------------------------------------------
            | PRECIO
            |--------------------------------------------------------------------------
            */

            $table->decimal('precio', 10, 2);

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
        Schema::dropIfExists('prestaciones');
    }
};