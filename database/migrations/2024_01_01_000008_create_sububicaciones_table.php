<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sububicaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bodega_id')->constrained('bodegas')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('tipo')->default('estante'); // estante, repisa, caja
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['bodega_id', 'nombre']);
            $table->index('bodega_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sububicaciones');
    }
};
