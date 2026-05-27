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
            $table->string('nombre');                  // Nombre del producto
            $table->text('descripcion')->nullable();   // Descripción larga (permite nulos)
            $table->decimal('precio', 8, 2);           // Precio (8 dígitos en total, 2 decimales)
            $table->integer('stock')->default(0);      // Cantidad disponible (por defecto 0)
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