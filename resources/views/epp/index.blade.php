@extends('layouts.app')

@section('title', 'EPP - EPP Manager')
@section('header', 'Equipos de Proteccion Personal')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0">Listado de EPP</h5>
    <a href="{{ route('epp.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Nuevo EPP
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <input type="text" name="busqueda" class="form-control form-control-sm" placeholder="Buscar..." value="{{ request('busqueda') }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="categoria_id" class="form-select form-select-sm">
                    <option value="">Todas las categorias</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="estado" class="form-select form-select-sm">
                    <option value="">Estado</option>
                    <option value="activo" {{ request('estado') === 'activo' ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ request('estado') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Filtrar</button>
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
                        <th>Categoria</th>
                        <th>Marca</th>
                        <th>Stock</th>
                        <th>Min.</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($epps as $epp)
                    <tr>
                        <td>
                            <a href="{{ route('epp.show', $epp) }}" class="text-decoration-none fw-semibold">{{ $epp->nombre }}</a>
                            @if($epp->codigo_interno)<br><small class="text-muted">{{ $epp->codigo_interno }}</small>@endif
                        </td>
                        <td>{{ $epp->categoria->nombre ?? '-' }}</td>
                        <td>{{ $epp->marca ?? '-' }}</td>
                        <td>
                            @if($epp->stock_actual <= 0)
                                <span class="badge bg-danger">{{ $epp->stock_actual }}</span>
                            @elseif($epp->stock_actual < $epp->stock_minimo)
                                <span class="badge bg-warning text-dark">{{ $epp->stock_actual }}</span>
                            @else
                                <span class="badge bg-success">{{ $epp->stock_actual }}</span>
                            @endif
                        </td>
                        <td>{{ $epp->stock_minimo }}</td>
                        <td><span class="badge {{ $epp->estado === 'activo' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($epp->estado) }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('epp.show', $epp) }}" class="btn btn-outline-primary" title="Ver"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('epp.edit', $epp) }}" class="btn btn-outline-secondary" title="Editar"><i class="bi bi-pencil"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No se encontraron EPP</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $epps->links() }}</div>
@endsection
