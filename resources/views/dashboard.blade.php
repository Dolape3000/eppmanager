@extends('layouts.app')

@section('title', 'Dashboard - EPP Manager')
@section('header', 'Dashboard')

@section('content')
<!-- Metric Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="{{ route('dashboard.filtrado', ['filtro' => 'todos']) }}" class="stat-card card text-decoration-none">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
                <div class="stat-value text-dark">{{ $totalEppActivos }}</div>
                <div class="stat-label">EPP Activos</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('dashboard.filtrado', ['filtro' => 'stock_bajo']) }}" class="stat-card card text-decoration-none">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
                <div class="stat-value text-dark">{{ $eppStockBajo }}</div>
                <div class="stat-label">Stock Bajo</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('dashboard.filtrado', ['filtro' => 'sin_stock']) }}" class="stat-card card text-decoration-none">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
                <div class="stat-value text-dark">{{ $eppAgotados }}</div>
                <div class="stat-label">Agotados</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="{{ route('dashboard.filtrado', ['filtro' => 'vencidos']) }}" class="stat-card card text-decoration-none">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="stat-icon bg-dark bg-opacity-10 text-dark">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                </div>
                <div class="stat-value text-dark">{{ $eppVencidos }}</div>
                <div class="stat-label">Vencidos</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-3">
    <!-- Alertas de Vencimiento -->
    @if($alertasVencimiento->count() > 0 || $lotesVencidos->count() > 0)
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex align-items-center gap-2">
                <i class="bi bi-bell text-warning"></i>
                <h6 class="mb-0">Alertas</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($lotesVencidos as $lote)
                    <div class="list-group-item list-group-item-danger d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $lote->epp->nombre }}</strong>
                            <br><small>Lote {{ $lote->codigo_lote }} - VENCIDO {{ $lote->fecha_vencimiento->format('d/m/Y') }}</small>
                        </div>
                        <span class="badge bg-danger">Vencido</span>
                    </div>
                    @endforeach
                    @foreach($alertasVencimiento as $lote)
                    <div class="list-group-item list-group-item-warning d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $lote->epp->nombre }}</strong>
                            <br><small>Lote {{ $lote->codigo_lote }} - Vence {{ $lote->fecha_vencimiento->format('d/m/Y') }} ({{ $lote->fecha_vencimiento->diffInDays(now()) }} dias)</small>
                        </div>
                        <span class="badge bg-warning text-dark">Proximo</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Actividad Reciente -->
    <div class="col-12 {{ ($alertasVencimiento->count() > 0 || $lotesVencidos->count() > 0) ? 'col-lg-6' : '' }}">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i>
                <h6 class="mb-0">Actividad Reciente</h6>
            </div>
            <div class="card-body p-0">
                @if($ultimosMovimientos->count() > 0)
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tipo</th>
                                <th>EPP</th>
                                <th>Cant.</th>
                                <th>Usuario</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ultimosMovimientos as $mov)
                            <tr>
                                <td><span class="badge {{ $mov->tipo_badge_class }}">{{ $mov->tipo_label }}</span></td>
                                <td>{{ $mov->epp->nombre ?? '-' }}</td>
                                <td>{{ $mov->cantidad }}</td>
                                <td>{{ $mov->usuario->nombre ?? '-' }}</td>
                                <td><small>{{ $mov->created_at->format('d/m H:i') }}</small></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-2">No hay movimientos registrados</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
