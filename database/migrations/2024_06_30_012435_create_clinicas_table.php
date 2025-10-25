<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clinica', function (Blueprint $table) {
            $table->id('id_clinica');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->string('direccion', 150);
            $table->string('telefono', 15);
            $table->timestamps();
        });

        // Insertar una clínica ficticia
        DB::table('clinica')->insert([
            'nombre' => 'Clínica Ficticia',
            'descripcion' => 'Una clínica ficticia para pruebas de migración.',
            'direccion' => '123 Calle Falsa',
            'telefono' => '555-1234',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinicas');
    }
};
