<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('epp_id')->constrained('epp')->cascadeOnDelete();
            $table->foreignId('lote_id')->nullable()->constrained('lotes')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->string('tipo'); // ingreso, asignacion, devolucion, baja, ajuste
            $table->integer('cantidad');
            $table->integer('stock_anterior');
            $table->integer('stock_posterior');
            $table->text('descripcion')->nullable();
            $table->string('referencia_tipo')->nullable(); // asignacion, devolucion, etc.
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->timestamps();

            $table->index('empresa_id');
            $table->index('epp_id');
            $table->index('tipo');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_stock');
    }
};
