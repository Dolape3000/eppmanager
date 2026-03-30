@extends('layouts.app')

@section('title', 'Reporte Trabajador - EPP Manager')
@section('header', 'Reporte por Trabajador')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0"><i class="bi bi-person me-1"></i> {{ $trabajador->nombre_completo }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('reportes.trabajador', ['trabajador_id' => $trabajador->id, 'pdf' => 1]) }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-pdf"></i> Descargar PDF</a>
        <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <div class="row">
            <div class="col-auto"><small class="text-muted">RUT:</small> <strong>{{ $trabajador->rut ?? '-' }}</strong></div>
            <div class="col-auto"><small class="text-muted">Cargo:</small> <strong>{{ $trabajador->cargo ?? '-' }}</strong></div>
            <div class="col-auto"><small class="text-muted">Area:</small> <strong>{{ $trabajador->area ?? '-' }}</strong></div>
            <div class="col-auto"><small class="text-muted">Total asignaciones:</small> <strong>{{ $asignaciones->count() }}</strong></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Codigo</th>
                        <th>Fecha</th>
                        <th>EPP</th>
                        <th>Cant.</th>
                        <th>Devuelto</th>
                        <th>Estado</th>
                        <th>Entregado por</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asignaciones as $asig)
                        @foreach($asig->detalles as $det)
                        <tr>
                            @if($loop->first)
                            <td rowspan="{{ $asig->detalles->count() }}"><a href="{{ route('asignaciones.show', $asig) }}">{{ $asig->codigo }}</a></td>
                            <td rowspan="{{ $asig->detalles->count() }}">{{ $asig->fecha_entrega->format('d/m/Y') }}</td>
                            @endif
                            <td>{{ $det->epp->nombre }}</td>
                            <td>{{ $det->cantidad }}</td>
                            <td>{{ $det->cantidad_devuelta }}</td>
                            @if($loop->first)
                            <td rowspan="{{ $asig->detalles->count() }}"><span class="badge {{ $asig->estado_badge_class }}">{{ $asig->estado_label }}</span></td>
                            <td rowspan="{{ $asig->detalles->count() }}">{{ $asig->usuario->nombre ?? '-' }}</td>
                            @endif
                        </tr>
                        @endforeach
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Sin asignaciones registradas</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
