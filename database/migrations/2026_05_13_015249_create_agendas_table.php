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
        Schema::create('agendas', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | SNAPSHOT DEL PACIENTE
            |--------------------------------------------------------------------------
            */

            $table->string('carnet');

            $table->string('nombre_completo');

            $table->string('seguro')
                    ->nullable();

            $table->integer('edad');

            $table->string('sexo', 20);

            $table->string('his')
                    ->nullable();

            /*
            |--------------------------------------------------------------------------
            | RELACIONES
            |--------------------------------------------------------------------------
            */

            $table->foreignId('paciente_id')
                    ->constrained('pacientes');



            $table->foreignId('servicio_id')
                    ->constrained('servicios');


$table->foreignId('personal_id')
      ->nullable()
      ->constrained('personals');




            $table->foreignId('recurso_id')
                    ->constrained('recursos');

            $table->foreignId('prestacion_id')
                    ->constrained('prestaciones');

            /*
            |--------------------------------------------------------------------------
            | FECHA Y HORAS
            |--------------------------------------------------------------------------
            */

            $table->date('fecha_atencion');

            /*
            |--------------------------------------------------------------------------
            | Hora que asigna el operador
            |--------------------------------------------------------------------------
            */

            $table->time('hora_inicio');

            /*
            |--------------------------------------------------------------------------
            | Calculada automáticamente por el sistema
            | según duración de la prestación
            |--------------------------------------------------------------------------
            */

            $table->time('hora_fin_programada');

            /*
            |--------------------------------------------------------------------------
            | Hora real de finalización
            | se llena cuando termina la atención
            |--------------------------------------------------------------------------
            */

            $table->time('hora_fin_real')
                    ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ESTADOS
            |--------------------------------------------------------------------------
            */

            $table->enum('estado', [

                'PROGRAMADO',
                'RECEPTADO',
                'EN_ATENCION',
                'FINALIZADO',
                'CANCELADO',
                'REPROGRAMADO',
                'AUSENTE'

            ])->default('PROGRAMADO');

            /*
            |--------------------------------------------------------------------------
            | INFORMACION ADICIONAL
            |--------------------------------------------------------------------------
            */

            $table->text('detalle')
                    ->nullable();

            $table->text('observaciones')
                    ->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};