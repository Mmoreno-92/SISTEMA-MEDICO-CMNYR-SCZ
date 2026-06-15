<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | MIGRAR DATOS DESDE personals.servicio_id
        | HACIA personal_servicio
        |--------------------------------------------------------------------------
        */

        $personales = DB::table('personals')->get();

        foreach ($personales as $personal)
        {
            /*
            |--------------------------------------------------------------------------
            | SOLO SI TIENE SERVICIO
            |--------------------------------------------------------------------------
            */

            if ($personal->servicio_id)
            {
                DB::table('personal_servicio')->insert([

                    'personal_id' => $personal->id,

                    'servicio_id' => $personal->servicio_id,

                    'estado' => 'ACTIVO',

                    'created_at' => now(),

                    'updated_at' => now()

                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('personal_servicio')->truncate();
    }
};