<?php

namespace App\Http\Controllers;

use App\Models\Epp;
use App\Models\Lote;
use App\Models\MovimientoStock;
use App\Models\Asignacion;
use App\Models\Trabajador;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEppActivos = Epp::activos()->count();
        $eppStockBajo = Epp::activos()->stockBajo()->count();
        $eppAgotados = Epp::activos()->agotados()->count();
        $eppVencidos = Epp::activos()->conLotesVencidos()->count();

        $ultimosMovimientos = MovimientoStock::with(['epp', 'usuario', 'lote'])
            ->orderBy('created_at', 'desc')
            ->limit(15)
            ->get();

        $alertasVencimiento = Lote::with('epp')
            ->activos()
            ->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<=', now()->addDays(30))
            ->where('fecha_vencimiento', '>', now())
            ->orderBy('fecha_vencimiento', 'asc')
            ->limit(10)
            ->get();

        $lotesVencidos = Lote::with('epp')
            ->where('estado', 'activo')
            ->where('cantidad_actual', '>', 0)
            ->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<=', now())
            ->orderBy('fecha_vencimiento', 'asc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalEppActivos',
            'eppStockBajo',
            'eppAgotados',
            'eppVencidos',
            'ultimosMovimientos',
            'alertasVencimiento',
            'lotesVencidos'
        ));
    }

    public function filtrado(Request $request)
    {
        $filtro = $request->get('filtro', 'todos');
        $busqueda = $request->get('busqueda');

        $query = Epp::with(['categoria', 'bodega', 'sububicacion'])->activos();

        switch ($filtro) {
            case 'stock_bajo':
                $query->stockBajo();
                break;
            case 'sin_stock':
                $query->agotados();
                break;
            case 'vencidos':
                $query->conLotesVencidos();
                break;
        }

        if ($busqueda) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'ilike', "%{$busqueda}%")
                  ->orWhere('codigo_interno', 'ilike', "%{$busqueda}%")
                  ->orWhere('marca', 'ilike', "%{$busqueda}%");
            });
        }

        $epps = $query->orderBy('nombre')->paginate(20);
        $epps->appends($request->query());

        return view('epp.filtrado', compact('epps', 'filtro', 'busqueda'));
    }
}
