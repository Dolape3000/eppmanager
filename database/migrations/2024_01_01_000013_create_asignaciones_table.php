<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->foreignId('trabajador_id')->constrained('trabajadores');
            $table->foreignId('user_id')->constrained('users'); // quien entrega
            $table->string('codigo')->unique();
            $table->date('fecha_entrega');
            $table->text('observaciones')->nullable();
            $table->string('firma_trabajador')->nullable(); // path de la imagen de firma
            $table->string('estado')->default('entregada'); // entregada, devuelta, parcial, anulada
            $table->timestamps();
            $table->softDeletes();

            $table->index('empresa_id');
            $table->index('trabajador_id');
            $table->index('estado');
        });

        Schema::create('asignacion_detalle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asignacion_id')->constrained('asignaciones')->cascadeOnDelete();
            $table->foreignId('epp_id')->constrained('epp');
            $table->foreignId('lote_id')->nullable()->constrained('lotes')->nullOnDelete();
            $table->integer('cantidad');
            $table->integer('cantidad_devuelta')->default(0);
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index('asignacion_id');
            $table->index('epp_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignacion_detalle');
        Schema::dropIfExists('asignaciones');
    }
};
