@extends('layouts.app')

@section('title', 'Devolucion - EPP Manager')
@section('header', 'Registrar Devolucion')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <h6 class="mb-0"><i class="bi bi-arrow-return-left me-1"></i> Devolucion - Asignacion {{ $asignacion->codigo }}</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <strong>Trabajador:</strong> {{ $asignacion->trabajador->nombre_completo }}
                    | <strong>Fecha entrega:</strong> {{ $asignacion->fecha_entrega->format('d/m/Y') }}
                </div>

                <form action="{{ route('devoluciones.store', $asignacion) }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Fecha Devolucion <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_devolucion" class="form-control" value="{{ old('fecha_devolucion', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label">Observaciones</label>
                            <input type="text" name="observaciones" class="form-control" value="{{ old('observaciones') }}">
                        </div>
                    </div>

                    <h6 class="border-bottom pb-2 mb-3">EPP Pendientes de Devolucion</h6>
                    @php $idx = 0; @endphp
                    @foreach($detallesPendientes as $detalle)
                    <div class="card border mb-2">
                        <div class="card-body py-2">
                            <div class="row g-2 align-items-center">
                                <div class="col-12 col-md-4">
                                    <strong>{{ $detalle->epp->nombre }}</strong>
                                    <br><small class="text-muted">Lote: {{ $detalle->lote->codigo_lote ?? '-' }} | Pendiente: {{ $detalle->cantidad_pendiente }}</small>
                                    <input type="hidden" name="items[{{ $idx }}][asignacion_detalle_id]" value="{{ $detalle->id }}">
                                </div>
                                <div class="col-4 col-md-2">
                                    <label class="form-label small">Cantidad</label>
                                    <input type="number" name="items[{{ $idx }}][cantidad_devuelta]" class="form-control form-control-sm" min="0" max="{{ $detalle->cantidad_pendiente }}" value="0">
                                </div>
                                <div class="col-4 col-md-3">
                                    <label class="form-label small">Estado EPP</label>
                                    <select name="items[{{ $idx }}][estado_epp]" class="form-select form-select-sm">
                                        <option value="bueno">Bueno</option>
                                        <option value="danado">Danado</option>
                                        <option value="perdido">Perdido</option>
                                    </select>
                                </div>
                                <div class="col-4 col-md-3">
                                    <label class="form-label small">Obs.</label>
                                    <input type="text" name="items[{{ $idx }}][observaciones]" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>
                    @php $idx++; @endphp
                    @endforeach

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Registrar Devolucion</button>
                        <a href="{{ route('asignaciones.show', $asignacion) }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
