@extends('layouts.app')

@section('title', $epp->nombre . ' - EPP Manager')
@section('header', 'Detalle EPP')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0">{{ $epp->nombre }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('lotes.create', $epp) }}" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Agregar Stock</a>
        <a href="{{ route('epp.edit', $epp) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Editar</a>
        <a href="{{ route('epp.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    </div>
</div>

<div class="row g-3">
    <!-- Info EPP -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @if($epp->imagen)
                    <img src="{{ Storage::url($epp->imagen) }}" class="img-fluid rounded mb-3" alt="{{ $epp->nombre }}">
                @endif
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Codigo:</td><td class="fw-semibold">{{ $epp->codigo_interno ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Categoria:</td><td>{{ $epp->categoria->nombre ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Marca:</td><td>{{ $epp->marca ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Modelo:</td><td>{{ $epp->modelo ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Bodega:</td><td>{{ $epp->bodega->nombre ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Ubicacion:</td><td>{{ $epp->sububicacion->nombre ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Stock:</td><td>
                        @if($epp->stock_actual <= 0)
                            <span class="badge bg-danger">{{ $epp->stock_actual }}</span>
                        @elseif($epp->stock_actual < $epp->stock_minimo)
                            <span class="badge bg-warning text-dark">{{ $epp->stock_actual }}</span>
                        @else
                            <span class="badge bg-success">{{ $epp->stock_actual }}</span>
                        @endif
                    </td></tr>
                    <tr><td class="text-muted">Minimo:</td><td>{{ $epp->stock_minimo }}</td></tr>
                    <tr><td class="text-muted">Estado:</td><td><span class="badge {{ $epp->estado === 'activo' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($epp->estado) }}</span></td></tr>
                </table>
                @if($epp->descripcion)
                    <hr>
                    <p class="small text-muted mb-0">{{ $epp->descripcion }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <!-- Lotes -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-box me-1"></i> Lotes</h6>
                <a href="{{ route('lotes.create', $epp) }}" class="btn btn-success btn-sm"><i class="bi bi-plus"></i> Nuevo Lote</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Lote</th>
                                <th>Inicial</th>
                                <th>Actual</th>
                                <th>Vencimiento</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($epp->lotes as $lote)
                            <tr class="{{ $lote->estaVencido() ? 'table-danger' : ($lote->proximoAVencer() ? 'table-warning' : '') }}">
                                <td><a href="{{ route('lotes.show', $lote) }}">{{ $lote->codigo_lote }}</a></td>
                                <td>{{ $lote->cantidad_inicial }}</td>
                                <td>{{ $lote->cantidad_actual }}</td>
                                <td>
                                    {{ $lote->fecha_vencimiento ? $lote->fecha_vencimiento->format('d/m/Y') : 'Sin venc.' }}
                                    @if($lote->estaVencido()) <span class="badge bg-danger">Vencido</span> @endif
                                    @if($lote->proximoAVencer()) <span class="badge bg-warning text-dark">Proximo</span> @endif
                                </td>
                                <td><span class="badge {{ $lote->estado === 'activo' ? 'bg-success' : ($lote->estado === 'vencido' ? 'bg-danger' : 'bg-secondary') }}">{{ ucfirst($lote->estado) }}</span></td>
                                <td>
                                    @if($lote->cantidad_actual > 0 && $lote->estado === 'activo')
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#bajaModal{{ $lote->id }}"><i class="bi bi-dash-circle"></i></button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-3 text-muted">Sin lotes registrados</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Movimientos -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <h6 class="mb-0"><i class="bi bi-clock-history me-1"></i> Ultimos Movimientos</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tipo</th>
                                <th>Cant.</th>
                                <th>Stock</th>
                                <th>Usuario</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($epp->movimientos as $mov)
                            <tr>
                                <td><span class="badge {{ $mov->tipo_badge_class }}">{{ $mov->tipo_label }}</span></td>
                                <td>{{ $mov->cantidad }}</td>
                                <td>{{ $mov->stock_anterior }} &rarr; {{ $mov->stock_posterior }}</td>
                                <td>{{ $mov->usuario->nombre ?? '-' }}</td>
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

<!-- Modales de Baja -->
@foreach($epp->lotes->where('estado', 'activo')->where('cantidad_actual', '>', 0) as $lote)
<div class="modal fade" id="bajaModal{{ $lote->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('lotes.baja', $lote) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title">Baja de Stock - Lote {{ $lote->codigo_lote }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Stock actual del lote: <strong>{{ $lote->cantidad_actual }}</strong></p>
                    <div class="mb-3">
                        <label class="form-label">Cantidad a dar de baja</label>
                        <input type="number" name="cantidad" class="form-control" min="1" max="{{ $lote->cantidad_actual }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motivo</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Registrar Baja</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
