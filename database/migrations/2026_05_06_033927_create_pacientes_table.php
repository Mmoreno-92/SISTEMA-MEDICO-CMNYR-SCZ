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
        Schema::create('pacientes', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | DATOS PERSONALES
            |--------------------------------------------------------------------------
            */

            $table->string('carnet')->unique();

            $table->enum('extension', [
                'QR',
                'SC',
                'BE',
                'PD',
                'TJ',
                'PT',
                'OR',
                'CBBA',
                'LP',
                'CH',
                'EXT'
            ]);

            $table->timestamp('fecha_registro')->useCurrent();

            // usuario que registró
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users');

            /*
            |--------------------------------------------------------------------------
            | NOMBRES
            |--------------------------------------------------------------------------
            */

            $table->string('nombre1');

            $table->string('nombre2')->nullable();

            $table->string('nombre3')->nullable();

            $table->string('apellido_paterno')->nullable();

            $table->string('apellido_materno')->nullable();

            $table->string('casada')->nullable();

            $table->string('viuda')->nullable();


            /*
            |--------------------------------------------------------------------------
            | DATOS CLÍNICOS
            |--------------------------------------------------------------------------
            */

            $table->date('fecha_nacimiento');

            $table->enum('sexo', [
                'MASCULINO',
                'FEMENINO'
            ]);

            $table->string('hc')->unique();

            $table->string('codigo_his')->nullable();

            /*
            |--------------------------------------------------------------------------
            | UBICACIÓN
            |--------------------------------------------------------------------------
            */

            $table->string('departamento');

            $table->string('localidad')->nullable();

            $table->enum('zona', [
                'URBANO',
                'RURAL'
            ])->nullable();

            $table->string('direccion')->nullable();

            $table->string('telefono')->nullable();

            /*
            |--------------------------------------------------------------------------
            | REFERENCIA
            |--------------------------------------------------------------------------
            */

            $table->string('centro_referencia')->nullable();

            $table->text('diagnostico_referencia')->nullable();

            /*
            |--------------------------------------------------------------------------
            | RELACIONES
            |--------------------------------------------------------------------------
            */

            // seguro
            $table->foreignId('seguro_id')
                  ->nullable()
                  ->constrained('seguros');

            // médico tratante
            $table->foreignId('medico_id')
                  ->nullable()
                  ->constrained('personals');

            /*
            |--------------------------------------------------------------------------
            | SERVICIO
            |--------------------------------------------------------------------------
            */

            $table->enum('servicio_prestado', [
                'MEDICINA_NUCLEAR',
                'RADIOTERAPIA_EXTERNA',
                'RADIOTERAPIA_INTERNA',
                'ONCOLOGIA_CLINICA'
            ]);

            /*
            |--------------------------------------------------------------------------
            | ESTADO ACTUAL
            |--------------------------------------------------------------------------
            */

            $table->enum('estado_actual', [
                'PRIMERA_CONSULTA',
                'EN_TRATAMIENTO',
                'TRATAMIENTO_FINALIZADO',
                'ABANDONO',
                'FALLECIO'
            ])->default('PRIMERA_CONSULTA');

            /*
            |--------------------------------------------------------------------------
            | OTROS
            |--------------------------------------------------------------------------
            */
          
            $table->string('ocupacion')->nullable();
         
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};