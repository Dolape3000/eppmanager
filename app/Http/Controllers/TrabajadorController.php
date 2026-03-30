<?php

namespace App\Http\Controllers;

use App\Models\Trabajador;
use Illuminate\Http\Request;

class TrabajadorController extends Controller
{
    public function index(Request $request)
    {
        $query = Trabajador::query();

        if ($request->filled('busqueda')) {
            $busqueda = $request->busqueda;
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'ilike', "%{$busqueda}%")
                  ->orWhere('apellido', 'ilike', "%{$busqueda}%")
                  ->orWhere('rut', 'ilike', "%{$busqueda}%")
                  ->orWhere('cargo', 'ilike', "%{$busqueda}%");
            });
        }

        if ($request->filled('activo')) {
            $query->where('activo', $request->boolean('activo'));
        }

        $trabajadores = $query->orderBy('apellido')->orderBy('nombre')->paginate(20);
        $trabajadores->appends($request->query());

        return view('trabajadores.index', compact('trabajadores'));
    }

    public function create()
    {
        return view('trabajadores.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rut' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
        ]);

        $validated['empresa_id'] = auth()->user()->empresa_id;

        Trabajador::create($validated);

        return redirect()->route('trabajadores.index')
            ->with('success', 'Trabajador registrado exitosamente.');
    }

    public function show(Trabajador $trabajador)
    {
        $trabajador->load(['asignaciones' => function ($q) {
            $q->with(['detalles.epp', 'usuario'])->orderBy('fecha_entrega', 'desc');
        }]);

        return view('trabajadores.show', compact('trabajador'));
    }

    public function edit(Trabajador $trabajador)
    {
        return view('trabajadores.edit', compact('trabajador'));
    }

    public function update(Request $request, Trabajador $trabajador)
    {
        $validated = $request->validate([
            'rut' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'activo' => 'boolean',
        ]);

        if (isset($validated['activo']) && !$validated['activo'] && $trabajador->tieneAsignacionesActivas()) {
            return back()->with('error', 'No se puede desactivar un trabajador con EPP activos asignados.');
        }

        $trabajador->update($validated);

        return redirect()->route('trabajadores.index')
            ->with('success', 'Trabajador actualizado exitosamente.');
    }
}
