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
        Schema::create('usuarios_alojamientos', function (Blueprint $table) {
            $table->id();

            // relacion con la tabla users (llave foranea)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // relacion con la tabla alojamientos (llave foranea)
            $table->foreignId('alojamiento_id')->constrained()->onDelete('cascade');
            // esto evita que un usuario añada el mismo alojamiento dos veces
            $table->unique(['user_id', 'alojamiento_id']);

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
        Schema::dropIfExists('usuarios_alojamientos');
    }
};
