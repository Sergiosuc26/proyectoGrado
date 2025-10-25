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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('ci', 20)->unique();
            $table->unsignedBigInteger('id_rol');
            $table->foreign('id_rol')->references('id_rol')->on('roles')->onDelete('cascade');
            $table->unsignedBigInteger('id_clinica'); // Clave foránea hacia clinica
            $table->foreign('id_clinica')->references('id_clinica')->on('clinica')->onDelete('cascade');
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('telefono', 15);
            $table->string('correo', 100)->unique();
            $table->string('password');
            $table->timestamps();
        });

        // Insertar usuarios por defecto
        DB::table('usuarios')->insert([
            [
                'ci' => '11111111',
                'id_rol' => 1,
                'id_clinica' => 1, // Relacionado con una clínica específica
                'nombre' => 'Administrador',
                'apellido' => 'Servidor',
                'telefono' => '77777777',
                'correo' => 'admin',
                'password' => '123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ci' => '12345678',
                'id_rol' => 1,
                'id_clinica' => 1, // Relacionado con una clínica específica
                'nombre' => 'Marcelo',
                'apellido' => 'Montan',
                'telefono' => '123456789',
                'correo' => 'marcelo.montan@gmail.com',
                'password' => '123',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
