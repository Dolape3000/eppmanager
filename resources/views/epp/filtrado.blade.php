@extends('layouts.app')

@section('title', 'EPP Filtrados - EPP Manager')
@section('header', 'EPP Filtrados')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h5 class="mb-0">
            @switch($filtro)
                @case('stock_bajo') EPP con Stock Bajo @break
                @case('sin_stock') EPP Sin Stock @break
                @case('vencidos') EPP con Lotes Vencidos @break
                @default Todos los EPP
            @endswitch
        </h5>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver al Dashboard
    </a>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <select name="filtro" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="todos" {{ $filtro === 'todos' ? 'selected' : '' }}>Todos</option>
                    <option value="stock_bajo" {{ $filtro === 'stock_bajo' ? 'selected' : '' }}>Stock Bajo</option>
                    <option value="sin_stock" {{ $filtro === 'sin_stock' ? 'selected' : '' }}>Sin Stock</option>
                    <option value="vencidos" {{ $filtro === 'vencidos' ? 'selected' : '' }}>Vencidos</option>
                </select>
            </div>
            <div class="col-12 col-md-5">
                <input type="text" name="busqueda" class="form-control form-control-sm" placeholder="Buscar por nombre, codigo, marca..." value="{{ $busqueda }}">
            </div>
            <div class="col-12 col-md-3">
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
                        <th>Categoria</th>
                        <th>Stock</th>
                        <th>Min.</th>
                        <th>Bodega</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($epps as $epp)
                    <tr>
                        <td>
                            <strong>{{ $epp->nombre }}</strong>
                            @if($epp->codigo_interno)<br><small class="text-muted">{{ $epp->codigo_interno }}</small>@endif
                        </td>
                        <td>{{ $epp->categoria->nombre ?? '-' }}</td>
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
                        <td>{{ $epp->bodega->nombre ?? '-' }}</td>
                        <td>
                            <a href="{{ route('epp.show', $epp) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No se encontraron EPP con este filtro</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $epps->links() }}</div>
@endsection
