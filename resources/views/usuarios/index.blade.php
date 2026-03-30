@extends('layouts.app')

@section('title', 'Usuarios - EPP Manager')
@section('header', 'Usuarios')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0">Usuarios del Sistema</h5>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nuevo Usuario</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-8">
                <input type="text" name="busqueda" class="form-control form-control-sm" placeholder="Buscar por nombre, email..." value="{{ request('busqueda') }}">
            </div>
            <div class="col-12 col-md-4">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Buscar</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Empresa</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                    <tr>
                        <td class="fw-semibold">{{ $usuario->nombre_completo }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td><span class="badge bg-primary">{{ $usuario->rol->nombre ?? '-' }}</span></td>
                        <td>{{ $usuario->empresa->nombre ?? '-' }}</td>
                        <td><span class="badge {{ $usuario->activo ? 'bg-success' : 'bg-secondary' }}">{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</span></td>
                        <td>
                            <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No se encontraron usuarios</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
