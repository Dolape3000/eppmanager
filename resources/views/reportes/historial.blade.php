@extends('layouts.app')

@section('title', 'Historial Completo - EPP Manager')
@section('header', 'Historial Completo')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0"><i class="bi bi-clock-history me-1"></i> Historial de Movimientos</h5>
    <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Reportes</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-2">
                <select name="tipo" class="form-select form-select-sm">
                    <option value="">Tipo</option>
                    <option value="ingreso" {{ request('tipo') === 'ingreso' ? 'selected' : '' }}>Ingreso</option>
                    <option value="asignacion" {{ request('tipo') === 'asignacion' ? 'selected' : '' }}>Asignacion</option>
                    <option value="devolucion" {{ request('tipo') === 'devolucion' ? 'selected' : '' }}>Devolucion</option>
                    <option value="baja" {{ request('tipo') === 'baja' ? 'selected' : '' }}>Baja</option>
                    <option value="ajuste" {{ request('tipo') === 'ajuste' ? 'selected' : '' }}>Ajuste</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select name="epp_id" class="form-select form-select-sm">
                    <option value="">Todos los EPP</option>
                    @foreach($epps as $epp)
                        <option value="{{ $epp->id }}" {{ request('epp_id') == $epp->id ? 'selected' : '' }}>{{ $epp->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="fecha_desde" class="form-control form-control-sm" value="{{ request('fecha_desde') }}">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="fecha_hasta" class="form-control form-control-sm" value="{{ request('fecha_hasta') }}">
            </div>
            <div class="col-12 col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-search"></i> Filtrar</button>
                <a href="{{ route('reportes.historial') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Fecha</th><th>Tipo</th><th>EPP</th><th>Cant.</th><th>Stock</th><th>Lote</th><th>Usuario</th><th>Descripcion</th></tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $mov)
                    <tr>
                        <td><small>{{ $mov->created_at->format('d/m/Y H:i') }}</small></td>
                        <td><span class="badge {{ $mov->tipo_badge_class }}">{{ $mov->tipo_label }}</span></td>
                        <td>{{ $mov->epp->nombre ?? '-' }}</td>
                        <td>{{ $mov->cantidad }}</td>
                        <td><small>{{ $mov->stock_anterior }} &rarr; {{ $mov->stock_posterior }}</small></td>
                        <td><small>{{ $mov->lote->codigo_lote ?? '-' }}</small></td>
                        <td>{{ $mov->usuario->nombre ?? '-' }}</td>
                        <td><small>{{ Str::limit($mov->descripcion, 30) }}</small></td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">No se encontraron movimientos</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $movimientos->links() }}</div>
@endsection
