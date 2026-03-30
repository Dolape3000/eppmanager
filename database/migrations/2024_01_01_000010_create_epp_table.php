<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('epp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->foreignId('bodega_id')->nullable()->constrained('bodegas')->nullOnDelete();
            $table->foreignId('sububicacion_id')->nullable()->constrained('sububicaciones')->nullOnDelete();
            $table->string('nombre');
            $table->string('codigo_interno')->nullable();
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('imagen')->nullable();
            $table->integer('stock_actual')->default(0);
            $table->integer('stock_minimo')->default(0);
            $table->string('estado')->default('activo'); // activo, inactivo
            $table->timestamps();
            $table->softDeletes();

            $table->index('empresa_id');
            $table->index('categoria_id');
            $table->index('estado');
            $table->unique(['empresa_id', 'codigo_interno']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('epp');
    }
};
