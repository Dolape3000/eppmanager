@extends('layouts.app')

@section('title', 'Reporte por Fechas - EPP Manager')
@section('header', 'Reporte por Fechas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0"><i class="bi bi-calendar-range me-1"></i> {{ $fechaDesde }} al {{ $fechaHasta }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.fechas', ['fecha_desde' => $fechaDesde, 'fecha_hasta' => $fechaHasta, 'pdf' => 1]) }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-pdf"></i> PDF</a>
        <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
</div>

<!-- Resumen -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-success">{{ $resumen['ingresos'] }}</div>
                <small class="text-muted">Ingresos</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-primary">{{ $resumen['asignaciones'] }}</div>
                <small class="text-muted">Asignaciones</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-info">{{ $resumen['devoluciones'] }}</div>
                <small class="text-muted">Devoluciones</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-3">
                <div class="fs-4 fw-bold text-danger">{{ $resumen['bajas'] }}</div>
                <small class="text-muted">Bajas</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>Fecha</th><th>Tipo</th><th>EPP</th><th>Cant.</th><th>Lote</th><th>Usuario</th><th>Descripcion</th></tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $mov)
                    <tr>
                        <td><small>{{ $mov->created_at->format('d/m/Y H:i') }}</small></td>
                        <td><span class="badge {{ $mov->tipo_badge_class }}">{{ $mov->tipo_label }}</span></td>
                        <td>{{ $mov->epp->nombre ?? '-' }}</td>
                        <td>{{ $mov->cantidad }}</td>
                        <td><small>{{ $mov->lote->codigo_lote ?? '-' }}</small></td>
                        <td>{{ $mov->usuario->nombre ?? '-' }}</td>
                        <td><small>{{ Str::limit($mov->descripcion, 30) }}</small></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">No hay movimientos en este periodo</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
