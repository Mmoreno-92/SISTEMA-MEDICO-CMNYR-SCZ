<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('personals', function (Blueprint $table) {
        $table->id();

        $table->string('carnet')->unique();

        $table->string('nombres');
        $table->string('apellido_paterno')->nullable();
        $table->string('apellido_materno')->nullable();

        // estado civil simplificado
        $table->string('estado_civil')->nullable(); 
        // ejemplos: SOLTERO, CASADO, VIUDO

        $table->string('tipo_personal'); // MEDICO, ADMIN, etc.

        $table->string('especialidad')->nullable();
      

        $table->string('telefono')->nullable();
        $table->string('direccion')->nullable();

        $table->boolean('activo')->default(true);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personals');
    }
};
