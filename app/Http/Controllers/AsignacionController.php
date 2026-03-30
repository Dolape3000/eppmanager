<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\AsignacionDetalle;
use App\Models\Epp;
use App\Models\Trabajador;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class AsignacionController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index(Request $request)
    {
        $query = Asignacion::with(['trabajador', 'usuario', 'detalles.epp']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('trabajador_id')) {
            $query->where('trabajador_id', $request->trabajador_id);
        }

        if ($request->filled('fecha_desde')) {
            $query->where('fecha_entrega', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->where('fecha_entrega', '<=', $request->fecha_hasta);
        }

        if ($request->filled('busqueda')) {
            $busqueda = $request->busqueda;
            $query->where(function ($q) use ($busqueda) {
                $q->where('codigo', 'ilike', "%{$busqueda}%")
                  ->orWhereHas('trabajador', function ($q2) use ($busqueda) {
                      $q2->where('nombre', 'ilike', "%{$busqueda}%")
                         ->orWhere('apellido', 'ilike', "%{$busqueda}%");
                  });
            });
        }

        $asignaciones = $query->orderBy('fecha_entrega', 'desc')->paginate(20);
        $asignaciones->appends($request->query());
        $trabajadores = Trabajador::where('activo', true)->orderBy('apellido')->get();

        return view('asignaciones.index', compact('asignaciones', 'trabajadores'));
    }

    public function create()
    {
        $trabajadores = Trabajador::where('activo', true)->orderBy('apellido')->get();
        $epps = Epp::activos()->where('stock_actual', '>', 0)->orderBy('nombre')->get();

        return view('asignaciones.create', compact('trabajadores', 'epps'));
    }

    public function getEppStock(Epp $epp)
    {
        $lotesFefo = $this->stockService->seleccionarLoteFefo($epp, $epp->stock_actual);

        return response()->json([
            'epp' => $epp,
            'stock_actual' => $epp->stock_actual,
            'lotes' => $lotesFefo['seleccion'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'trabajador_id' => 'required|exists:trabajadores,id',
            'fecha_entrega' => 'required|date',
            'observaciones' => 'nullable|string',
            'firma' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.epp_id' => 'required|exists:epp,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.lote_id' => 'nullable|exists:lotes,id',
        ]);

        try {
            $asignacion = DB::transaction(function () use ($validated, $request) {
                $firmaPath = null;
                if (!empty($validated['firma'])) {
                    $firmaData = $validated['firma'];
                    $firmaData = str_replace('data:image/png;base64,', '', $firmaData);
                    $firmaData = str_replace(' ', '+', $firmaData);
                    $nombreFirma = 'firmas/' . uniqid('firma_') . '.png';
                    Storage::disk('public')->put($nombreFirma, base64_decode($firmaData));
                    $firmaPath = $nombreFirma;
                }

                $asignacion = Asignacion::create([
                    'empresa_id' => auth()->user()->empresa_id,
                    'trabajador_id' => $validated['trabajador_id'],
                    'user_id' => auth()->id(),
                    'codigo' => Asignacion::generarCodigo(auth()->user()->empresa_id),
                    'fecha_entrega' => $validated['fecha_entrega'],
                    'observaciones' => $validated['observaciones'] ?? null,
                    'firma_trabajador' => $firmaPath,
                    'estado' => Asignacion::ESTADO_ENTREGADA,
                ]);

                foreach ($validated['items'] as $item) {
                    $epp = Epp::findOrFail($item['epp_id']);

                    if (!empty($item['lote_id'])) {
                        $loteId = $item['lote_id'];
                        $lote = $epp->lotes()->findOrFail($loteId);
                    } else {
                        $fefo = $this->stockService->seleccionarLoteFefo($epp, $item['cantidad']);
                        if (empty($fefo['seleccion'])) {
                            throw new \Exception("No hay stock disponible para {$epp->nombre}");
                        }
                        $lote = $fefo['seleccion'][0]['lote'];
                        $loteId = $lote->id;
                    }

                    AsignacionDetalle::create([
                        'asignacion_id' => $asignacion->id,
                        'epp_id' => $epp->id,
                        'lote_id' => $loteId,
                        'cantidad' => $item['cantidad'],
                    ]);

                    $this->stockService->registrarAsignacion(
                        $epp,
                        $lote,
                        $item['cantidad'],
                        auth()->id(),
                        $asignacion->id
                    );
                }

                return $asignacion;
            });

            return redirect()->route('asignaciones.show', $asignacion)
                ->with('success', 'Asignacion registrada exitosamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al registrar la asignacion: ' . $e->getMessage());
        }
    }

    public function show(Asignacion $asignacion)
    {
        $asignacion->load(['trabajador', 'usuario', 'detalles.epp', 'detalles.lote', 'devoluciones.detalles']);

        return view('asignaciones.show', compact('asignacion'));
    }

    public function anular(Asignacion $asignacion)
    {
        if ($asignacion->estado !== Asignacion::ESTADO_ENTREGADA) {
            return back()->with('error', 'Solo se pueden anular asignaciones en estado Entregada.');
        }

        DB::transaction(function () use ($asignacion) {
            foreach ($asignacion->detalles as $detalle) {
                if ($detalle->lote) {
                    $this->stockService->registrarDevolucion(
                        $detalle->epp,
                        $detalle->lote,
                        $detalle->cantidad - $detalle->cantidad_devuelta,
                        auth()->id(),
                        $asignacion->id,
                        'bueno'
                    );
                }
            }

            $asignacion->update(['estado' => Asignacion::ESTADO_ANULADA]);
        });

        return redirect()->route('asignaciones.show', $asignacion)
            ->with('success', 'Asignacion anulada exitosamente. El stock ha sido restaurado.');
    }

    public function pdf(Asignacion $asignacion)
    {
        $asignacion->load(['trabajador', 'usuario', 'detalles.epp', 'detalles.lote', 'empresa']);

        $pdf = Pdf::loadView('pdf.asignacion', compact('asignacion'));
        $pdf->setPaper('letter');

        return $pdf->download("asignacion-{$asignacion->codigo}.pdf");
    }
}
