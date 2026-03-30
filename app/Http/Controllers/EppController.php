<?php

namespace App\Http\Controllers;

use App\Models\Epp;
use App\Models\Categoria;
use App\Models\Bodega;
use App\Models\Sububicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EppController extends Controller
{
    public function index(Request $request)
    {
        $query = Epp::with(['categoria', 'bodega', 'sububicacion']);

        if ($request->filled('busqueda')) {
            $busqueda = $request->busqueda;
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'ilike', "%{$busqueda}%")
                  ->orWhere('codigo_interno', 'ilike', "%{$busqueda}%")
                  ->orWhere('marca', 'ilike', "%{$busqueda}%")
                  ->orWhere('modelo', 'ilike', "%{$busqueda}%");
            });
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $epps = $query->orderBy('nombre')->paginate(20);
        $epps->appends($request->query());
        $categorias = Categoria::orderBy('nombre')->get();

        return view('epp.index', compact('epps', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $bodegas = Bodega::where('activo', true)->orderBy('nombre')->get();

        return view('epp.create', compact('categorias', 'bodegas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'bodega_id' => 'nullable|exists:bodegas,id',
            'sububicacion_id' => 'nullable|exists:sububicaciones,id',
            'codigo_interno' => 'nullable|string|max:255',
            'marca' => 'nullable|string|max:255',
            'modelo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'stock_minimo' => 'nullable|integer|min:0',
            'imagen' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            $validated['imagen'] = $request->file('imagen')->store('epp/imagenes', 'public');
        }

        $validated['empresa_id'] = auth()->user()->empresa_id;
        $validated['stock_minimo'] = $validated['stock_minimo'] ?? 0;

        Epp::create($validated);

        return redirect()->route('epp.index')
            ->with('success', 'EPP registrado exitosamente.');
    }

    public function show(Epp $epp)
    {
        $epp->load(['categoria', 'bodega', 'sububicacion', 'lotes' => function ($q) {
            $q->orderBy('fecha_vencimiento', 'asc');
        }, 'movimientos' => function ($q) {
            $q->with(['usuario', 'lote'])->orderBy('created_at', 'desc')->limit(20);
        }]);

        return view('epp.show', compact('epp'));
    }

    public function edit(Epp $epp)
    {
        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $bodegas = Bodega::where('activo', true)->orderBy('nombre')->get();
        $sububicaciones = $epp->bodega_id
            ? Sububicacion::where('bodega_id', $epp->bodega_id)->where('activo', true)->get()
            : collect();

        return view('epp.edit', compact('epp', 'categorias', 'bodegas', 'sububicaciones'));
    }

    public function update(Request $request, Epp $epp)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'bodega_id' => 'nullable|exists:bodegas,id',
            'sububicacion_id' => 'nullable|exists:sububicaciones,id',
            'codigo_interno' => 'nullable|string|max:255',
            'marca' => 'nullable|string|max:255',
            'modelo' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'stock_minimo' => 'nullable|integer|min:0',
            'estado' => 'required|in:activo,inactivo',
            'imagen' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagen')) {
            if ($epp->imagen) {
                Storage::disk('public')->delete($epp->imagen);
            }
            $validated['imagen'] = $request->file('imagen')->store('epp/imagenes', 'public');
        }

        $epp->update($validated);

        return redirect()->route('epp.show', $epp)
            ->with('success', 'EPP actualizado exitosamente.');
    }

    public function getSububicaciones(Request $request)
    {
        $sububicaciones = Sububicacion::where('bodega_id', $request->bodega_id)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'tipo']);

        return response()->json($sububicaciones);
    }
}
