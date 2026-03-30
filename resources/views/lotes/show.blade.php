@extends('layouts.app')

@section('title', 'Lote ' . $lote->codigo_lote . ' - EPP Manager')
@section('header', 'Detalle Lote')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0"><i class="bi bi-box me-1"></i> Lote: {{ $lote->codigo_lote }}</h5>
    <a href="{{ route('epp.show', $lote->epp) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver a EPP</a>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">EPP:</td><td><a href="{{ route('epp.show', $lote->epp) }}">{{ $lote->epp->nombre }}</a></td></tr>
                    <tr><td class="text-muted">Codigo Lote:</td><td class="fw-semibold">{{ $lote->codigo_lote }}</td></tr>
                    <tr><td class="text-muted">Cantidad Inicial:</td><td>{{ $lote->cantidad_inicial }}</td></tr>
                    <tr><td class="text-muted">Cantidad Actual:</td><td><span class="badge {{ $lote->cantidad_actual > 0 ? 'bg-success' : 'bg-danger' }}">{{ $lote->cantidad_actual }}</span></td></tr>
                    <tr><td class="text-muted">Fecha Ingreso:</td><td>{{ $lote->fecha_ingreso->format('d/m/Y') }}</td></tr>
                    <tr><td class="text-muted">Vencimiento:</td><td>
                        {{ $lote->fecha_vencimiento ? $lote->fecha_vencimiento->format('d/m/Y') : 'Sin vencimiento' }}
                        @if($lote->estaVencido()) <span class="badge bg-danger">Vencido</span> @endif
                        @if($lote->proximoAVencer()) <span class="badge bg-warning text-dark">Proximo a vencer</span> @endif
                    </td></tr>
                    <tr><td class="text-muted">Proveedor:</td><td>{{ $lote->proveedor ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Factura:</td><td>{{ $lote->numero_factura ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Estado:</td><td><span class="badge {{ $lote->estado === 'activo' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($lote->estado) }}</span></td></tr>
                </table>
                @if($lote->observaciones)
                    <hr><p class="small text-muted mb-0">{{ $lote->observaciones }}</p>
                @endif
            </div>
        </div>

        @if($lote->archivosAdjuntos->count() > 0)
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-paperclip me-1"></i> Archivos Adjuntos</h6></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($lote->archivosAdjuntos as $archivo)
                    <a href="{{ Storage::url($archivo->ruta) }}" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                        <i class="bi {{ str_contains($archivo->mime_type, 'pdf') ? 'bi-file-pdf text-danger' : 'bi-file-image text-primary' }} fs-4"></i>
                        <div>
                            <div>{{ $archivo->nombre_original }}</div>
                            <small class="text-muted">{{ number_format($archivo->tamano / 1024, 1) }} KB</small>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-clock-history me-1"></i> Movimientos del Lote</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Tipo</th><th>Cant.</th><th>Usuario</th><th>Descripcion</th><th>Fecha</th></tr>
                        </thead>
                        <tbody>
                            @forelse($lote->movimientos as $mov)
                            <tr>
                                <td><span class="badge {{ $mov->tipo_badge_class }}">{{ $mov->tipo_label }}</span></td>
                                <td>{{ $mov->cantidad }}</td>
                                <td>{{ $mov->usuario->nombre ?? '-' }}</td>
                                <td><small>{{ Str::limit($mov->descripcion, 40) }}</small></td>
                                <td><small>{{ $mov->created_at->format('d/m/Y H:i') }}</small></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-3 text-muted">Sin movimientos</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
