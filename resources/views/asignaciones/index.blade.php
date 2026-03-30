@extends('layouts.app')

@section('title', 'Asignaciones - EPP Manager')
@section('header', 'Asignaciones')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0">Historial de Asignaciones</h5>
    <a href="{{ route('asignaciones.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva Asignacion</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <input type="text" name="busqueda" class="form-control form-control-sm" placeholder="Buscar codigo, trabajador..." value="{{ request('busqueda') }}">
            </div>
            <div class="col-6 col-md-2">
                <select name="estado" class="form-select form-select-sm">
                    <option value="">Estado</option>
                    <option value="entregada" {{ request('estado') === 'entregada' ? 'selected' : '' }}>Entregada</option>
                    <option value="devuelta" {{ request('estado') === 'devuelta' ? 'selected' : '' }}>Devuelta</option>
                    <option value="parcial" {{ request('estado') === 'parcial' ? 'selected' : '' }}>Parcial</option>
                    <option value="anulada" {{ request('estado') === 'anulada' ? 'selected' : '' }}>Anulada</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="trabajador_id" class="form-select form-select-sm">
                    <option value="">Trabajador</option>
                    @foreach($trabajadores as $t)
                        <option value="{{ $t->id }}" {{ request('trabajador_id') == $t->id ? 'selected' : '' }}>{{ $t->nombre_completo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="fecha_desde" class="form-control form-control-sm" value="{{ request('fecha_desde') }}" placeholder="Desde">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="fecha_hasta" class="form-control form-control-sm" value="{{ request('fecha_hasta') }}" placeholder="Hasta">
            </div>
            <div class="col-12 col-md-1">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i></button>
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
                        <th>Codigo</th>
                        <th>Trabajador</th>
                        <th>Fecha</th>
                        <th>EPP</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asignaciones as $asig)
                    <tr>
                        <td><a href="{{ route('asignaciones.show', $asig) }}" class="fw-semibold text-decoration-none">{{ $asig->codigo }}</a></td>
                        <td>{{ $asig->trabajador->nombre_completo ?? '-' }}</td>
                        <td>{{ $asig->fecha_entrega->format('d/m/Y') }}</td>
                        <td>
                            @foreach($asig->detalles->take(2) as $det)
                                <span class="badge bg-light text-dark">{{ $det->epp->nombre ?? '-' }}</span>
                            @endforeach
                            @if($asig->detalles->count() > 2)
                                <span class="badge bg-secondary">+{{ $asig->detalles->count() - 2 }}</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $asig->estado_badge_class }}">{{ $asig->estado_label }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('asignaciones.show', $asig) }}" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('asignaciones.pdf', $asig) }}" class="btn btn-outline-secondary" title="Descargar PDF"><i class="bi bi-file-pdf"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">No se encontraron asignaciones</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $asignaciones->links() }}</div>
@endsection
