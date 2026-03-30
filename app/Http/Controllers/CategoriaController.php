<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('epps')->orderBy('nombre')->paginate(20);
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);

        $validated['empresa_id'] = auth()->user()->empresa_id;

        Categoria::create($validated);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria creada exitosamente.');
    }

    public function edit(Categoria $categoria)
    {
        if ($categoria->tieneEppsAsociados()) {
            return redirect()->route('categorias.index')
                ->with('warning', 'No se puede editar una categoria con EPP asociados.');
        }

        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        if ($categoria->tieneEppsAsociados()) {
            return redirect()->route('categorias.index')
                ->with('warning', 'No se puede editar una categoria con EPP asociados.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean',
        ]);

        $categoria->update($validated);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria actualizada exitosamente.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->tieneEppsAsociados()) {
            return redirect()->route('categorias.index')
                ->with('error', 'No se puede eliminar una categoria con EPP asociados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria eliminada exitosamente.');
    }
}
