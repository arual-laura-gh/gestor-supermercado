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
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre', 20); // Columna 'nombre'
        $table->string('marca', 20); // Columna 'marca'
        $table->decimal('precio', 8, 2); // Columna 'precio' (decimal con 2 decimales)
        $table->integer('stock'); // Columna 'stock'
        $table->string('imagen')->nullable(); // Columna 'imagen' (la hacemos opcional en la BD)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
