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
        Schema::create('laboratorios', function (Blueprint $table) {
            $table->id('id_laboratorio');
            $table->string('codigo', 100);
            $table->unsignedBigInteger('id_hospital');
            $table->date('fecha_de_ingreso');
            $table->date('fecha_de_entrega')->nullable();
            $table->enum('estado', ['en progreso', 'pendiente', 'completado']);
            $table->unsignedBigInteger('id_documento')->nullable();
            $table->boolean('Aprobado')->default(false);
            $table->timestamps();

            $table->foreign('id_hospital')->references('id_hospital')->on('hospitales')->onDelete('cascade');
            $table->foreign('id_documento')->references('id_documento')->on('documento')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laboratorios');
    }
};
