<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devoluciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('asignacion_id')->constrained('asignaciones');
            $table->foreignId('user_id')->constrained('users'); // quien recibe
            $table->date('fecha_devolucion');
            $table->string('tipo')->default('total'); // total, parcial
            $table->string('estado_epp')->default('bueno'); // bueno, danado, perdido
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index('empresa_id');
            $table->index('asignacion_id');
        });

        Schema::create('devolucion_detalle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('devolucion_id')->constrained('devoluciones')->cascadeOnDelete();
            $table->foreignId('asignacion_detalle_id')->constrained('asignacion_detalle');
            $table->foreignId('epp_id')->constrained('epp');
            $table->integer('cantidad_devuelta');
            $table->string('estado_epp')->default('bueno'); // bueno, danado, perdido
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devolucion_detalle');
        Schema::dropIfExists('devoluciones');
    }
};
