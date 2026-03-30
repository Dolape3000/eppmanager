<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['rol', 'empresa']);

        if (!auth()->user()->esSuperAdmin()) {
            $query->where('empresa_id', auth()->user()->empresa_id);
        }

        if ($request->filled('busqueda')) {
            $busqueda = $request->busqueda;
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'ilike', "%{$busqueda}%")
                  ->orWhere('apellido', 'ilike', "%{$busqueda}%")
                  ->orWhere('email', 'ilike', "%{$busqueda}%");
            });
        }

        $usuarios = $query->orderBy('nombre')->paginate(20);
        $usuarios->appends($request->query());

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Role::all();
        $empresas = auth()->user()->esSuperAdmin()
            ? Empresa::where('activo', true)->orderBy('nombre')->get()
            : collect();

        return view('usuarios.create', compact('roles', 'empresas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'rol_id' => 'required|exists:roles,id',
            'empresa_id' => 'nullable|exists:empresas,id',
            'telefono' => 'nullable|string|max:20',
        ]);

        if (!auth()->user()->esSuperAdmin()) {
            $validated['empresa_id'] = auth()->user()->empresa_id;
        }

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    public function edit(User $usuario)
    {
        $roles = Role::all();
        $empresas = auth()->user()->esSuperAdmin()
            ? Empresa::where('activo', true)->orderBy('nombre')->get()
            : collect();

        return view('usuarios.edit', compact('usuario', 'roles', 'empresas'));
    }

    public function update(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $usuario->id,
            'password' => 'nullable|string|min:8|confirmed',
            'rol_id' => 'required|exists:roles,id',
            'empresa_id' => 'nullable|exists:empresas,id',
            'telefono' => 'nullable|string|max:20',
            'activo' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if (!auth()->user()->esSuperAdmin()) {
            $validated['empresa_id'] = auth()->user()->empresa_id;
        }

        $usuario->update($validated);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente.');
    }
}
