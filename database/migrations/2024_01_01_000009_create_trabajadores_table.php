<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trabajadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
            $table->string('rut', 20)->nullable();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('cargo')->nullable();
            $table->string('area')->nullable();
            $table->string('email')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('empresa_id');
            $table->unique(['empresa_id', 'rut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trabajadores');
    }
};
