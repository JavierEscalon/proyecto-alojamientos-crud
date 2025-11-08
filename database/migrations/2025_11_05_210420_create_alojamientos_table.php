<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('alojamientos', function (Blueprint $table) {
            $table->id(); // el id autoincremental
            $table->string('nombre');
            $table->text('descripcion')->nullable(); // puede estar vacio
            $table->string('ubicacion')->nullable();
            $table->decimal('precio_noche', 8, 2); // 8 digitos totales, 2 despues del punto
            $table->string('ruta_imagen')->nullable()->default('default.jpg');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alojamientos');
    }
};
