<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\User;
use App\Models\Role;
use App\Models\Categoria;
use App\Models\Bodega;
use App\Models\Sububicacion;
use App\Models\Trabajador;
use App\Models\Epp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Empresa demo
        $empresa = Empresa::create([
            'nombre' => 'Constructora Demo SpA',
            'rut' => '76.123.456-7',
            'direccion' => 'Av. Providencia 1234, Santiago',
            'telefono' => '+56 2 1234 5678',
            'email' => 'contacto@constructorademo.cl',
            'activo' => true,
        ]);

        // Roles
        $rolSuperAdmin = Role::where('slug', Role::SUPER_ADMIN)->first();
        $rolAdmin = Role::where('slug', Role::ADMIN_EMPRESA)->first();
        $rolEncargado = Role::where('slug', Role::ENCARGADO_BODEGA)->first();
        $rolTrabajador = Role::where('slug', Role::TRABAJADOR)->first();

        // Usuarios
        User::create([
            'nombre' => 'Super',
            'apellido' => 'Admin',
            'email' => 'admin@eppmanager.cl',
            'password' => Hash::make('password'),
            'empresa_id' => $empresa->id,
            'rol_id' => $rolSuperAdmin->id,
            'activo' => true,
        ]);

        User::create([
            'nombre' => 'Carlos',
            'apellido' => 'Rodriguez',
            'email' => 'carlos@constructorademo.cl',
            'password' => Hash::make('password'),
            'empresa_id' => $empresa->id,
            'rol_id' => $rolAdmin->id,
            'activo' => true,
        ]);

        User::create([
            'nombre' => 'Maria',
            'apellido' => 'Gonzalez',
            'email' => 'maria@constructorademo.cl',
            'password' => Hash::make('password'),
            'empresa_id' => $empresa->id,
            'rol_id' => $rolEncargado->id,
            'activo' => true,
        ]);

        // Categorias
        $catCabeza = Categoria::create(['empresa_id' => $empresa->id, 'nombre' => 'Proteccion de Cabeza', 'descripcion' => 'Cascos y protecciones craneales']);
        $catOjos = Categoria::create(['empresa_id' => $empresa->id, 'nombre' => 'Proteccion Visual', 'descripcion' => 'Lentes y antiparras de seguridad']);
        $catManos = Categoria::create(['empresa_id' => $empresa->id, 'nombre' => 'Proteccion de Manos', 'descripcion' => 'Guantes de seguridad']);
        $catPies = Categoria::create(['empresa_id' => $empresa->id, 'nombre' => 'Proteccion de Pies', 'descripcion' => 'Zapatos y botas de seguridad']);
        $catResp = Categoria::create(['empresa_id' => $empresa->id, 'nombre' => 'Proteccion Respiratoria', 'descripcion' => 'Mascarillas y respiradores']);
        $catCuerpo = Categoria::create(['empresa_id' => $empresa->id, 'nombre' => 'Proteccion Corporal', 'descripcion' => 'Chalecos, arnes, ropa reflectante']);

        // Bodegas
        $bodega1 = Bodega::create(['empresa_id' => $empresa->id, 'nombre' => 'Bodega Central', 'direccion' => 'Av. Providencia 1234', 'descripcion' => 'Bodega principal']);
        $bodega2 = Bodega::create(['empresa_id' => $empresa->id, 'nombre' => 'Bodega Obra Norte', 'direccion' => 'Camino La Pirca s/n', 'descripcion' => 'Bodega en obra norte']);

        // Sububicaciones
        $est1 = Sububicacion::create(['bodega_id' => $bodega1->id, 'nombre' => 'Estante A-1', 'tipo' => 'estante']);
        $est2 = Sububicacion::create(['bodega_id' => $bodega1->id, 'nombre' => 'Estante A-2', 'tipo' => 'estante']);
        $rep1 = Sububicacion::create(['bodega_id' => $bodega1->id, 'nombre' => 'Repisa B-1', 'tipo' => 'repisa']);
        $caja1 = Sububicacion::create(['bodega_id' => $bodega1->id, 'nombre' => 'Caja C-1', 'tipo' => 'caja']);
        Sububicacion::create(['bodega_id' => $bodega2->id, 'nombre' => 'Estante 1', 'tipo' => 'estante']);

        // Trabajadores
        $trab1 = Trabajador::create(['empresa_id' => $empresa->id, 'rut' => '12.345.678-9', 'nombre' => 'Juan', 'apellido' => 'Perez', 'cargo' => 'Operador Grua', 'area' => 'Construccion', 'email' => 'jperez@demo.cl', 'telefono' => '+56912345678']);
        $trab2 = Trabajador::create(['empresa_id' => $empresa->id, 'rut' => '11.222.333-4', 'nombre' => 'Pedro', 'apellido' => 'Soto', 'cargo' => 'Soldador', 'area' => 'Metalurgia', 'email' => 'psoto@demo.cl']);
        $trab3 = Trabajador::create(['empresa_id' => $empresa->id, 'rut' => '15.666.777-8', 'nombre' => 'Ana', 'apellido' => 'Martinez', 'cargo' => 'Electricista', 'area' => 'Instalaciones', 'email' => 'amartinez@demo.cl']);
        Trabajador::create(['empresa_id' => $empresa->id, 'rut' => '16.888.999-0', 'nombre' => 'Luis', 'apellido' => 'Hernandez', 'cargo' => 'Carpintero', 'area' => 'Construccion']);
        Trabajador::create(['empresa_id' => $empresa->id, 'rut' => '14.555.444-3', 'nombre' => 'Rosa', 'apellido' => 'Diaz', 'cargo' => 'Pintora', 'area' => 'Terminaciones']);

        // EPP Items
        $epp1 = Epp::create(['empresa_id' => $empresa->id, 'nombre' => 'Casco de Seguridad MSA V-Gard', 'categoria_id' => $catCabeza->id, 'bodega_id' => $bodega1->id, 'sububicacion_id' => $est1->id, 'codigo_interno' => 'EPP-001', 'marca' => 'MSA', 'modelo' => 'V-Gard', 'descripcion' => 'Casco de seguridad con suspension Fas-Trac III', 'stock_minimo' => 10, 'stock_actual' => 25]);
        $epp2 = Epp::create(['empresa_id' => $empresa->id, 'nombre' => 'Lentes de Seguridad 3M', 'categoria_id' => $catOjos->id, 'bodega_id' => $bodega1->id, 'sububicacion_id' => $est2->id, 'codigo_interno' => 'EPP-002', 'marca' => '3M', 'modelo' => 'SecureFit 400', 'descripcion' => 'Lentes antiempanantes y antirrayaduras', 'stock_minimo' => 20, 'stock_actual' => 5]);
        $epp3 = Epp::create(['empresa_id' => $empresa->id, 'nombre' => 'Guantes de Nitrilo', 'categoria_id' => $catManos->id, 'bodega_id' => $bodega1->id, 'sububicacion_id' => $rep1->id, 'codigo_interno' => 'EPP-003', 'marca' => 'Ansell', 'modelo' => 'HyFlex 11-800', 'descripcion' => 'Guantes mecanicos de nitrilo', 'stock_minimo' => 30, 'stock_actual' => 50]);
        $epp4 = Epp::create(['empresa_id' => $empresa->id, 'nombre' => 'Zapatos de Seguridad', 'categoria_id' => $catPies->id, 'bodega_id' => $bodega1->id, 'sububicacion_id' => $caja1->id, 'codigo_interno' => 'EPP-004', 'marca' => 'Bata', 'modelo' => 'Industrials', 'descripcion' => 'Zapatos con punta de acero', 'stock_minimo' => 5, 'stock_actual' => 0]);
        $epp5 = Epp::create(['empresa_id' => $empresa->id, 'nombre' => 'Respirador 3M N95', 'categoria_id' => $catResp->id, 'bodega_id' => $bodega1->id, 'sububicacion_id' => $est1->id, 'codigo_interno' => 'EPP-005', 'marca' => '3M', 'modelo' => '8210', 'descripcion' => 'Mascarilla N95 desechable', 'stock_minimo' => 50, 'stock_actual' => 100]);
        $epp6 = Epp::create(['empresa_id' => $empresa->id, 'nombre' => 'Chaleco Reflectante', 'categoria_id' => $catCuerpo->id, 'bodega_id' => $bodega2->id, 'codigo_interno' => 'EPP-006', 'marca' => 'Steelpro', 'modelo' => 'VR-01', 'descripcion' => 'Chaleco reflectante clase 2', 'stock_minimo' => 15, 'stock_actual' => 20]);

        // Lotes with different expiry dates for FEFO demo
        $user = User::where('email', 'maria@constructorademo.cl')->first();

        \App\Models\Lote::create(['empresa_id' => $empresa->id, 'epp_id' => $epp1->id, 'codigo_lote' => 'LOT-CASCO-001', 'cantidad_inicial' => 25, 'cantidad_actual' => 25, 'fecha_ingreso' => now()->subMonths(2), 'fecha_vencimiento' => now()->addYears(3), 'proveedor' => 'MSA Chile', 'numero_factura' => 'FAC-2024-001']);
        \App\Models\Lote::create(['empresa_id' => $empresa->id, 'epp_id' => $epp2->id, 'codigo_lote' => 'LOT-LENTES-001', 'cantidad_inicial' => 30, 'cantidad_actual' => 5, 'fecha_ingreso' => now()->subMonths(6), 'fecha_vencimiento' => now()->addDays(15), 'proveedor' => '3M Chile']);
        \App\Models\Lote::create(['empresa_id' => $empresa->id, 'epp_id' => $epp3->id, 'codigo_lote' => 'LOT-GUANT-001', 'cantidad_inicial' => 50, 'cantidad_actual' => 50, 'fecha_ingreso' => now()->subMonth(), 'fecha_vencimiento' => now()->addYear(), 'proveedor' => 'Ansell Ltda', 'numero_factura' => 'FAC-2024-010']);
        \App\Models\Lote::create(['empresa_id' => $empresa->id, 'epp_id' => $epp5->id, 'codigo_lote' => 'LOT-RESP-001', 'cantidad_inicial' => 60, 'cantidad_actual' => 60, 'fecha_ingreso' => now()->subMonths(3), 'fecha_vencimiento' => now()->subDays(5), 'proveedor' => '3M Chile', 'estado' => 'activo']);
        \App\Models\Lote::create(['empresa_id' => $empresa->id, 'epp_id' => $epp5->id, 'codigo_lote' => 'LOT-RESP-002', 'cantidad_inicial' => 40, 'cantidad_actual' => 40, 'fecha_ingreso' => now()->subWeek(), 'fecha_vencimiento' => now()->addMonths(6), 'proveedor' => '3M Chile']);
        \App\Models\Lote::create(['empresa_id' => $empresa->id, 'epp_id' => $epp6->id, 'codigo_lote' => 'LOT-CHAL-001', 'cantidad_inicial' => 20, 'cantidad_actual' => 20, 'fecha_ingreso' => now()->subWeeks(2), 'proveedor' => 'Steelpro']);
    }
}
