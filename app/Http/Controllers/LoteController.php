<?php

namespace App\Http\Controllers;

use App\Models\Epp;
use App\Models\Lote;
use App\Models\ArchivoAdjunto;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LoteController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function create(Epp $epp)
    {
        return view('lotes.create', compact('epp'));
    }

    public function store(Request $request, Epp $epp)
    {
        $validated = $request->validate([
            'codigo_lote' => 'nullable|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'fecha_ingreso' => 'required|date',
            'fecha_vencimiento' => 'nullable|date|after:fecha_ingreso',
            'proveedor' => 'nullable|string|max:255',
            'numero_factura' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
            'factura' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        if (empty($validated['codigo_lote'])) {
            $validated['codigo_lote'] = 'LOT-' . strtoupper(Str::random(8));
        }

        $lote = $this->stockService->registrarIngreso($epp, $validated, auth()->id());

        if ($request->hasFile('factura')) {
            $file = $request->file('factura');
            $nombreArchivo = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $ruta = $file->storeAs('lotes/facturas', $nombreArchivo, 'public');

            ArchivoAdjunto::create([
                'empresa_id' => auth()->user()->empresa_id,
                'adjuntable_type' => Lote::class,
                'adjuntable_id' => $lote->id,
                'nombre_original' => $file->getClientOriginalName(),
                'nombre_archivo' => $nombreArchivo,
                'ruta' => $ruta,
                'mime_type' => $file->getMimeType(),
                'tamano' => $file->getSize(),
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('epp.show', $epp)
            ->with('success', 'Lote registrado y stock actualizado exitosamente.');
    }

    public function show(Lote $lote)
    {
        $lote->load(['epp', 'archivosAdjuntos', 'movimientos' => function ($q) {
            $q->with('usuario')->orderBy('created_at', 'desc');
        }]);

        return view('lotes.show', compact('lote'));
    }

    public function baja(Request $request, Lote $lote)
    {
        $validated = $request->validate([
            'cantidad' => 'required|integer|min:1|max:' . $lote->cantidad_actual,
            'descripcion' => 'nullable|string',
        ]);

        $this->stockService->registrarBaja(
            $lote->epp,
            $lote,
            $validated['cantidad'],
            auth()->id(),
            $validated['descripcion'] ?? ''
        );

        return redirect()->route('epp.show', $lote->epp)
            ->with('success', 'Baja de stock registrada exitosamente.');
    }
}
