<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\MovimientoStock;
use App\Models\Trabajador;
use App\Models\Epp;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function index()
    {
        $trabajadores = Trabajador::where('activo', true)->orderBy('apellido')->get();
        return view('reportes.index', compact('trabajadores'));
    }

    public function porTrabajador(Request $request)
    {
        $request->validate([
            'trabajador_id' => 'required|exists:trabajadores,id',
        ]);

        $trabajador = Trabajador::findOrFail($request->trabajador_id);
        $asignaciones = Asignacion::with(['detalles.epp', 'detalles.lote', 'usuario'])
            ->where('trabajador_id', $trabajador->id)
            ->orderBy('fecha_entrega', 'desc')
            ->get();

        if ($request->has('pdf')) {
            $pdf = Pdf::loadView('pdf.reporte-trabajador', compact('trabajador', 'asignaciones'));
            $pdf->setPaper('letter');
            return $pdf->download("reporte-trabajador-{$trabajador->rut}.pdf");
        }

        return view('reportes.por-trabajador', compact('trabajador', 'asignaciones'));
    }

    public function porFechas(Request $request)
    {
        $request->validate([
            'fecha_desde' => 'required|date',
            'fecha_hasta' => 'required|date|after_or_equal:fecha_desde',
        ]);

        $movimientos = MovimientoStock::with(['epp', 'usuario', 'lote'])
            ->whereBetween('created_at', [$request->fecha_desde, $request->fecha_hasta . ' 23:59:59'])
            ->orderBy('created_at', 'desc')
            ->get();

        $resumen = [
            'ingresos' => $movimientos->where('tipo', 'ingreso')->sum('cantidad'),
            'asignaciones' => $movimientos->where('tipo', 'asignacion')->sum('cantidad'),
            'devoluciones' => $movimientos->where('tipo', 'devolucion')->sum('cantidad'),
            'bajas' => $movimientos->where('tipo', 'baja')->sum('cantidad'),
        ];

        $fechaDesde = $request->fecha_desde;
        $fechaHasta = $request->fecha_hasta;

        if ($request->has('pdf')) {
            $pdf = Pdf::loadView('pdf.reporte-fechas', compact('movimientos', 'resumen', 'fechaDesde', 'fechaHasta'));
            $pdf->setPaper('letter', 'landscape');
            return $pdf->download("reporte-{$fechaDesde}-a-{$fechaHasta}.pdf");
        }

        return view('reportes.por-fechas', compact('movimientos', 'resumen', 'fechaDesde', 'fechaHasta'));
    }

    public function historial(Request $request)
    {
        $query = MovimientoStock::with(['epp', 'usuario', 'lote']);

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('epp_id')) {
            $query->where('epp_id', $request->epp_id);
        }

        if ($request->filled('fecha_desde')) {
            $query->where('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('created_at', '<=', $request->fecha_hasta . ' 23:59:59');
        }

        $movimientos = $query->orderBy('created_at', 'desc')->paginate(30);
        $movimientos->appends($request->query());
        $epps = Epp::orderBy('nombre')->get();

        return view('reportes.historial', compact('movimientos', 'epps'));
    }
}
