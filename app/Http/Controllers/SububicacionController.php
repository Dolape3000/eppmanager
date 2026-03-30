<?php

namespace App\Http\Controllers;

use App\Models\Bodega;
use App\Models\Sububicacion;
use Illuminate\Http\Request;

class SububicacionController extends Controller
{
    public function store(Request $request, Bodega $bodega)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:estante,repisa,caja',
            'descripcion' => 'nullable|string',
        ]);

        $bodega->sububicaciones()->create($validated);

        return redirect()->route('bodegas.show', $bodega)
            ->with('success', 'Sububicacion creada exitosamente.');
    }

    public function update(Request $request, Sububicacion $sububicacion)
    {
        if ($sububicacion->tieneEppsAsociados()) {
            return back()->with('warning', 'No se puede editar una sububicacion con EPP asociados.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:estante,repisa,caja',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        $sububicacion->update($validated);

        return redirect()->route('bodegas.show', $sububicacion->bodega)
            ->with('success', 'Sububicacion actualizada exitosamente.');
    }

    public function destroy(Sububicacion $sububicacion)
    {
        if ($sububicacion->tieneEppsAsociados()) {
            return back()->with('error', 'No se puede eliminar una sububicacion con EPP asociados.');
        }

        $bodega = $sububicacion->bodega;
        $sububicacion->delete();

        return redirect()->route('bodegas.show', $bodega)
            ->with('success', 'Sububicacion eliminada exitosamente.');
    }
}
