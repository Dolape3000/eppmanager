<?php

namespace App\Http\Controllers;

use App\Models\Bodega;
use Illuminate\Http\Request;

class BodegaController extends Controller
{
    public function index()
    {
        $bodegas = Bodega::withCount(['sububicaciones', 'epps'])->orderBy('nombre')->paginate(20);
        return view('bodegas.index', compact('bodegas'));
    }

    public function create()
    {
        return view('bodegas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $validated['empresa_id'] = auth()->user()->empresa_id;

        Bodega::create($validated);

        return redirect()->route('bodegas.index')
            ->with('success', 'Bodega creada exitosamente.');
    }

    public function show(Bodega $bodega)
    {
        $bodega->load(['sububicaciones', 'epps.categoria']);
        return view('bodegas.show', compact('bodega'));
    }

    public function edit(Bodega $bodega)
    {
        if ($bodega->tieneEppsAsociados()) {
            return redirect()->route('bodegas.index')
                ->with('warning', 'No se puede editar una bodega con EPP asociados.');
        }

        return view('bodegas.edit', compact('bodega'));
    }

    public function update(Request $request, Bodega $bodega)
    {
        if ($bodega->tieneEppsAsociados()) {
            return redirect()->route('bodegas.index')
                ->with('warning', 'No se puede editar una bodega con EPP asociados.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        $bodega->update($validated);

        return redirect()->route('bodegas.index')
            ->with('success', 'Bodega actualizada exitosamente.');
    }

    public function destroy(Bodega $bodega)
    {
        if ($bodega->tieneEppsAsociados()) {
            return redirect()->route('bodegas.index')
                ->with('error', 'No se puede eliminar una bodega con EPP asociados.');
        }

        $bodega->delete();

        return redirect()->route('bodegas.index')
            ->with('success', 'Bodega eliminada exitosamente.');
    }
}
