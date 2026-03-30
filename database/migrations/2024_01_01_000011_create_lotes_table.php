<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('epp_id')->constrained('epp')->cascadeOnDelete();
            $table->string('codigo_lote');
            $table->integer('cantidad_inicial');
            $table->integer('cantidad_actual');
            $table->date('fecha_ingreso');
            $table->date('fecha_vencimiento')->nullable();
            $table->string('proveedor')->nullable();
            $table->string('numero_factura')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('estado')->default('activo'); // activo, agotado, vencido
            $table->timestamps();
            $table->softDeletes();

            $table->index('empresa_id');
            $table->index('epp_id');
            $table->index('fecha_vencimiento');
            $table->index('estado');
            $table->unique(['empresa_id', 'codigo_lote']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
