@extends('layouts.app')

@section('title', 'Trabajadores - EPP Manager')
@section('header', 'Trabajadores')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0">Trabajadores</h5>
    <a href="{{ route('trabajadores.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nuevo Trabajador</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-6">
                <input type="text" name="busqueda" class="form-control form-control-sm" placeholder="Buscar por nombre, RUT, cargo..." value="{{ request('busqueda') }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="activo" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="1" {{ request('activo') === '1' ? 'selected' : '' }}>Activos</option>
                    <option value="0" {{ request('activo') === '0' ? 'selected' : '' }}>Inactivos</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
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
                        <th>RUT</th>
                        <th>Cargo</th>
                        <th>Area</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trabajadores as $trab)
                    <tr>
                        <td>
                            <a href="{{ route('trabajadores.show', $trab) }}" class="text-decoration-none fw-semibold">{{ $trab->nombre_completo }}</a>
                            @if($trab->email)<br><small class="text-muted">{{ $trab->email }}</small>@endif
                        </td>
                        <td>{{ $trab->rut ?? '-' }}</td>
                        <td>{{ $trab->cargo ?? '-' }}</td>
                        <td>{{ $trab->area ?? '-' }}</td>
                        <td><span class="badge {{ $trab->activo ? 'bg-success' : 'bg-secondary' }}">{{ $trab->activo ? 'Activo' : 'Inactivo' }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('trabajadores.show', $trab) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('trabajadores.edit', $trab) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No se encontraron trabajadores</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $trabajadores->links() }}</div>
@endsection
