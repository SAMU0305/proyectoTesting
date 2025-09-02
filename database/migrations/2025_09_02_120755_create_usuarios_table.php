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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('rut', 100);
            $table->string('nombres', 100);
            $table->string('apellidos', 255);
            $table->date('fecha_nacimiento');
            $table->string('direccion', 255);
            $table->string('ciudad', 255);
            $table->string('telefono', 15)->nullable();
            $table->string('email', 255)->unique();
            $table->string('estado_civil', 255)->nullable();
            $table->text('comentarios')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
