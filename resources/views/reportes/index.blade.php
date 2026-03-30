@extends('layouts.app')

@section('title', 'Reportes - EPP Manager')
@section('header', 'Reportes')

@section('content')
<h5 class="mb-4">Centro de Reportes</h5>

<div class="row g-3">
    <!-- Por Trabajador -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6><i class="bi bi-person me-1 text-primary"></i> Reporte por Trabajador</h6>
                <p class="small text-muted">Historial completo de EPP asignados a un trabajador especifico.</p>
                <form action="{{ route('reportes.trabajador') }}" method="GET">
                    <div class="mb-3">
                        <select name="trabajador_id" class="form-select form-select-sm" required>
                            <option value="">Seleccionar trabajador...</option>
                            @foreach($trabajadores as $t)
                                <option value="{{ $t->id }}">{{ $t->nombre_completo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Ver Reporte</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Por Fechas -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6><i class="bi bi-calendar-range me-1 text-success"></i> Reporte por Fechas</h6>
                <p class="small text-muted">Movimientos de stock en un rango de fechas.</p>
                <form action="{{ route('reportes.fechas') }}" method="GET">
                    <div class="mb-2">
                        <input type="date" name="fecha_desde" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <input type="date" name="fecha_hasta" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-search"></i> Ver Reporte</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Historial Completo -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6><i class="bi bi-clock-history me-1 text-warning"></i> Historial Completo</h6>
                <p class="small text-muted">Todos los movimientos de stock del sistema con filtros avanzados.</p>
                <a href="{{ route('reportes.historial') }}" class="btn btn-warning btn-sm w-100"><i class="bi bi-list-ul"></i> Ver Historial</a>
            </div>
        </div>
    </div>
</div>
@endsection
