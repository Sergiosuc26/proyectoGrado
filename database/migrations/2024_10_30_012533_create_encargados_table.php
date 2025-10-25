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
        Schema::create('encargados', function (Blueprint $table) {
            $table->string('ci', 20)->primary();
            $table->string('nombre', 100);
            $table->string('telefono', 15);
            $table->text('descripcion')->nullable();
            $table->unsignedBigInteger('id_hospital');
            $table->timestamps();

            $table->foreign('id_hospital')->references('id_hospital')->on('hospitales')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encargados');
    }
};
