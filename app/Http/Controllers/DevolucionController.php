<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Devolucion;
use App\Models\DevolucionDetalle;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevolucionController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function create(Asignacion $asignacion)
    {
        if (!in_array($asignacion->estado, [Asignacion::ESTADO_ENTREGADA, Asignacion::ESTADO_PARCIAL])) {
            return back()->with('error', 'No se puede registrar devolucion para esta asignacion.');
        }

        $asignacion->load(['trabajador', 'detalles.epp', 'detalles.lote']);

        $detallesPendientes = $asignacion->detalles->filter(function ($detalle) {
            return $detalle->cantidad_pendiente > 0;
        });

        return view('devoluciones.create', compact('asignacion', 'detallesPendientes'));
    }

    public function store(Request $request, Asignacion $asignacion)
    {
        $validated = $request->validate([
            'fecha_devolucion' => 'required|date',
            'observaciones' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.asignacion_detalle_id' => 'required|exists:asignacion_detalle,id',
            'items.*.cantidad_devuelta' => 'required|integer|min:1',
            'items.*.estado_epp' => 'required|in:bueno,danado,perdido',
            'items.*.observaciones' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($validated, $asignacion) {
                $todasDevueltas = true;

                $devolucion = Devolucion::create([
                    'empresa_id' => auth()->user()->empresa_id,
                    'asignacion_id' => $asignacion->id,
                    'user_id' => auth()->id(),
                    'fecha_devolucion' => $validated['fecha_devolucion'],
                    'tipo' => 'parcial',
                    'observaciones' => $validated['observaciones'] ?? null,
                ]);

                foreach ($validated['items'] as $item) {
                    $detalle = $asignacion->detalles()->findOrFail($item['asignacion_detalle_id']);

                    if ($item['cantidad_devuelta'] > $detalle->cantidad_pendiente) {
                        throw new \Exception("La cantidad a devolver excede lo pendiente para {$detalle->epp->nombre}");
                    }

                    DevolucionDetalle::create([
                        'devolucion_id' => $devolucion->id,
                        'asignacion_detalle_id' => $detalle->id,
                        'epp_id' => $detalle->epp_id,
                        'cantidad_devuelta' => $item['cantidad_devuelta'],
                        'estado_epp' => $item['estado_epp'],
                        'observaciones' => $item['observaciones'] ?? null,
                    ]);

                    $detalle->cantidad_devuelta += $item['cantidad_devuelta'];
                    $detalle->save();

                    $this->stockService->registrarDevolucion(
                        $detalle->epp,
                        $detalle->lote,
                        $item['cantidad_devuelta'],
                        auth()->id(),
                        $devolucion->id,
                        $item['estado_epp']
                    );
                }

                foreach ($asignacion->detalles()->get() as $det) {
                    if ($det->cantidad_pendiente > 0) {
                        $todasDevueltas = false;
                        break;
                    }
                }

                $devolucion->update(['tipo' => $todasDevueltas ? 'total' : 'parcial']);
                $asignacion->update([
                    'estado' => $todasDevueltas ? Asignacion::ESTADO_DEVUELTA : Asignacion::ESTADO_PARCIAL,
                ]);
            });

            return redirect()->route('asignaciones.show', $asignacion)
                ->with('success', 'Devolucion registrada exitosamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al registrar devolucion: ' . $e->getMessage());
        }
    }
}
