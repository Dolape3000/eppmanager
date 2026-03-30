@extends('layouts.app')

@section('title', $bodega->nombre . ' - EPP Manager')
@section('header', 'Detalle Bodega')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0"><i class="bi bi-building me-1"></i> {{ $bodega->nombre }}</h5>
    <a href="{{ route('bodegas.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Direccion:</td><td>{{ $bodega->direccion ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Descripcion:</td><td>{{ $bodega->descripcion ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Estado:</td><td><span class="badge {{ $bodega->activo ? 'bg-success' : 'bg-secondary' }}">{{ $bodega->activo ? 'Activa' : 'Inactiva' }}</span></td></tr>
                </table>
            </div>
        </div>

        <!-- Sububicaciones -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-grid me-1"></i> Sububicaciones</h6>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newSubModal"><i class="bi bi-plus"></i></button>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($bodega->sububicaciones as $sub)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $sub->nombre }}</strong>
                            <br><small class="text-muted">{{ ucfirst($sub->tipo) }}</small>
                        </div>
                        @if(!$sub->tieneEppsAsociados())
                        <form action="{{ route('sububicaciones.destroy', $sub) }}" method="POST" onsubmit="return confirm('Eliminar?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @else
                        <span class="badge bg-info">Con EPP</span>
                        @endif
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted py-3">Sin sububicaciones</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-box-seam me-1"></i> EPP en esta bodega</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>EPP</th><th>Categoria</th><th>Stock</th><th>Ubicacion</th></tr>
                        </thead>
                        <tbody>
                            @forelse($bodega->epps as $epp)
                            <tr>
                                <td><a href="{{ route('epp.show', $epp) }}">{{ $epp->nombre }}</a></td>
                                <td>{{ $epp->categoria->nombre ?? '-' }}</td>
                                <td><span class="badge {{ $epp->stock_actual > 0 ? 'bg-success' : 'bg-danger' }}">{{ $epp->stock_actual }}</span></td>
                                <td>{{ $epp->sububicacion->nombre ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted">Sin EPP en esta bodega</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nueva Sububicacion -->
<div class="modal fade" id="newSubModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('sububicaciones.store', $bodega) }}" method="POST">
                @csrf
                <div class="modal-header"><h6 class="modal-title">Nueva Sububicacion</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select">
                            <option value="estante">Estante</option>
                            <option value="repisa">Repisa</option>
                            <option value="caja">Caja</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripcion</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
