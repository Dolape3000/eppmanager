@extends('layouts.app')

@section('title', 'Bodegas - EPP Manager')
@section('header', 'Bodegas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0">Bodegas</h5>
    <a href="{{ route('bodegas.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva Bodega</a>
</div>

<div class="row g-3">
    @forelse($bodegas as $bodega)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="mb-0"><i class="bi bi-building me-1 text-primary"></i> {{ $bodega->nombre }}</h6>
                    <span class="badge {{ $bodega->activo ? 'bg-success' : 'bg-secondary' }}">{{ $bodega->activo ? 'Activa' : 'Inactiva' }}</span>
                </div>
                @if($bodega->direccion)<p class="small text-muted mb-2"><i class="bi bi-geo-alt"></i> {{ $bodega->direccion }}</p>@endif
                <div class="d-flex gap-3 mb-3">
                    <span class="small"><i class="bi bi-grid me-1"></i>{{ $bodega->sububicaciones_count }} ubicaciones</span>
                    <span class="small"><i class="bi bi-box me-1"></i>{{ $bodega->epps_count }} EPP</span>
                </div>
                <div class="d-flex gap-1">
                    <a href="{{ route('bodegas.show', $bodega) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Ver</a>
                    @if(!$bodega->tieneEppsAsociados())
                    <a href="{{ route('bodegas.edit', $bodega) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="text-center py-5 text-muted"><i class="bi bi-building fs-1"></i><p class="mt-2">No hay bodegas registradas</p></div></div>
    @endforelse
</div>
<div class="mt-3">{{ $bodegas->links() }}</div>
@endsection
