<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguros', function (Blueprint $table) {

            $table->id();

            $table->string('nombre');

            $table->enum('estado', [
                'VIGENTE',
                'NO_VIGENTE'
            ])->default('VIGENTE');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguros');
    }
};