@extends('layouts.app')

@section('title', $trabajador->nombre_completo . ' - EPP Manager')
@section('header', 'Detalle Trabajador')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0"><i class="bi bi-person me-1"></i> {{ $trabajador->nombre_completo }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('trabajadores.edit', $trabajador) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Editar</a>
        <a href="{{ route('trabajadores.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">RUT:</td><td>{{ $trabajador->rut ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Cargo:</td><td>{{ $trabajador->cargo ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Area:</td><td>{{ $trabajador->area ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Email:</td><td>{{ $trabajador->email ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Telefono:</td><td>{{ $trabajador->telefono ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Estado:</td><td><span class="badge {{ $trabajador->activo ? 'bg-success' : 'bg-secondary' }}">{{ $trabajador->activo ? 'Activo' : 'Inactivo' }}</span></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <h6 class="mb-0"><i class="bi bi-clipboard-check me-1"></i> Historial de Asignaciones</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Codigo</th>
                                <th>Fecha</th>
                                <th>EPP</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($trabajador->asignaciones as $asig)
                            <tr>
                                <td><a href="{{ route('asignaciones.show', $asig) }}">{{ $asig->codigo }}</a></td>
                                <td>{{ $asig->fecha_entrega->format('d/m/Y') }}</td>
                                <td>
                                    @foreach($asig->detalles as $det)
                                        <span class="badge bg-light text-dark">{{ $det->epp->nombre }} ({{ $det->cantidad }})</span>
                                    @endforeach
                                </td>
                                <td><span class="badge {{ $asig->estado_badge_class }}">{{ $asig->estado_label }}</span></td>
                                <td><a href="{{ route('asignaciones.show', $asig) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-3 text-muted">Sin asignaciones</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
