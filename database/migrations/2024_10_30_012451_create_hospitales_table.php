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
        Schema::create('hospitales', function (Blueprint $table) {
            $table->id('id_hospital');
            $table->unsignedBigInteger('id_clinica');
            $table->string('nombre', 100);
            $table->string('telefono', 15);
            $table->string('direccion', 150);
            $table->string('correo', 100)->unique();
            $table->string('contrasenia');
            $table->string('responsable', 100);
            $table->timestamps();

            $table->foreign('id_clinica')->references('id_clinica')->on('clinica')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hospitales');
    }
};
