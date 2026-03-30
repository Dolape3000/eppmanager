@extends('layouts.app')

@section('title', 'Asignacion ' . $asignacion->codigo . ' - EPP Manager')
@section('header', 'Detalle Asignacion')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0"><i class="bi bi-clipboard-check me-1"></i> {{ $asignacion->codigo }}</h5>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('asignaciones.pdf', $asignacion) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-pdf"></i> PDF</a>
        @if(in_array($asignacion->estado, ['entregada', 'parcial']))
            <a href="{{ route('devoluciones.create', $asignacion) }}" class="btn btn-info btn-sm"><i class="bi bi-arrow-return-left"></i> Devolucion</a>
        @endif
        @if($asignacion->estado === 'entregada')
            <form action="{{ route('asignaciones.anular', $asignacion) }}" method="POST" onsubmit="return confirm('Anular esta asignacion? El stock sera restaurado.')">
                @csrf
                <button class="btn btn-danger btn-sm"><i class="bi bi-x-circle"></i> Anular</button>
            </form>
        @endif
        <a href="{{ route('asignaciones.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Codigo:</td><td class="fw-semibold">{{ $asignacion->codigo }}</td></tr>
                    <tr><td class="text-muted">Trabajador:</td><td><a href="{{ route('trabajadores.show', $asignacion->trabajador) }}">{{ $asignacion->trabajador->nombre_completo }}</a></td></tr>
                    <tr><td class="text-muted">RUT:</td><td>{{ $asignacion->trabajador->rut ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Fecha Entrega:</td><td>{{ $asignacion->fecha_entrega->format('d/m/Y') }}</td></tr>
                    <tr><td class="text-muted">Entregado por:</td><td>{{ $asignacion->usuario->nombre_completo ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Estado:</td><td><span class="badge {{ $asignacion->estado_badge_class }}">{{ $asignacion->estado_label }}</span></td></tr>
                </table>
                @if($asignacion->observaciones)
                    <hr><p class="small text-muted mb-0">{{ $asignacion->observaciones }}</p>
                @endif

                @if($asignacion->firma_trabajador)
                <hr>
                <p class="text-muted small mb-1">Firma del trabajador:</p>
                <img src="{{ Storage::url($asignacion->firma_trabajador) }}" class="img-fluid border rounded" alt="Firma" style="max-height:120px;">
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <!-- Detalle EPP -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-box-seam me-1"></i> EPP Asignados</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>EPP</th><th>Lote</th><th>Cant.</th><th>Devuelto</th><th>Pendiente</th></tr>
                        </thead>
                        <tbody>
                            @foreach($asignacion->detalles as $det)
                            <tr>
                                <td><a href="{{ route('epp.show', $det->epp) }}">{{ $det->epp->nombre }}</a></td>
                                <td>{{ $det->lote->codigo_lote ?? '-' }}</td>
                                <td>{{ $det->cantidad }}</td>
                                <td>{{ $det->cantidad_devuelta }}</td>
                                <td>
                                    @if($det->cantidad_pendiente > 0)
                                        <span class="badge bg-warning text-dark">{{ $det->cantidad_pendiente }}</span>
                                    @else
                                        <span class="badge bg-success">0</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Devoluciones -->
        @if($asignacion->devoluciones->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-arrow-return-left me-1"></i> Devoluciones</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Fecha</th><th>Tipo</th><th>Recibido por</th><th>Items</th></tr>
                        </thead>
                        <tbody>
                            @foreach($asignacion->devoluciones as $dev)
                            <tr>
                                <td>{{ $dev->fecha_devolucion->format('d/m/Y') }}</td>
                                <td><span class="badge {{ $dev->tipo === 'total' ? 'bg-success' : 'bg-info' }}">{{ ucfirst($dev->tipo) }}</span></td>
                                <td>{{ $dev->usuario->nombre ?? '-' }}</td>
                                <td>{{ $dev->detalles->count() }} items</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
