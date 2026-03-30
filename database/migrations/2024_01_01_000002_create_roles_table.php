<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->string('slug')->unique();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        DB::table('roles')->insert([
            ['nombre' => 'Super Administrador', 'slug' => 'super-admin', 'descripcion' => 'Acceso total al sistema', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Administrador Empresa', 'slug' => 'admin-empresa', 'descripcion' => 'Administrador de una empresa', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Encargado de Bodega', 'slug' => 'encargado-bodega', 'descripcion' => 'Encargado de gestionar bodegas y stock', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Trabajador', 'slug' => 'trabajador', 'descripcion' => 'Usuario trabajador con acceso limitado', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
