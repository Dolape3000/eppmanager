@extends('layouts.app')

@section('title', 'Nuevo EPP - EPP Manager')
@section('header', 'Registrar EPP')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <h6 class="mb-0"><i class="bi bi-plus-circle me-1"></i> Nuevo EPP</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('epp.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-8">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Codigo Interno</label>
                            <input type="text" name="codigo_interno" class="form-control" value="{{ old('codigo_interno') }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Categoria <span class="text-danger">*</span></label>
                            <select name="categoria_id" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ old('categoria_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label">Marca</label>
                            <input type="text" name="marca" class="form-control" value="{{ old('marca') }}">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label">Modelo</label>
                            <input type="text" name="modelo" class="form-control" value="{{ old('modelo') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripcion</label>
                            <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion') }}</textarea>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Bodega</label>
                            <select name="bodega_id" class="form-select" id="bodegaSelect">
                                <option value="">Sin asignar</option>
                                @foreach($bodegas as $bodega)
                                    <option value="{{ $bodega->id }}" {{ old('bodega_id') == $bodega->id ? 'selected' : '' }}>{{ $bodega->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Sububicacion</label>
                            <select name="sububicacion_id" class="form-select" id="sububicacionSelect">
                                <option value="">Seleccionar bodega primero</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label">Stock Minimo</label>
                            <input type="number" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', 0) }}" min="0">
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label">Imagen</label>
                            <input type="file" name="imagen" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar</button>
                        <a href="{{ route('epp.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('bodegaSelect').addEventListener('change', function() {
    const bodegaId = this.value;
    const subSelect = document.getElementById('sububicacionSelect');
    subSelect.innerHTML = '<option value="">Cargando...</option>';

    if (!bodegaId) {
        subSelect.innerHTML = '<option value="">Seleccionar bodega primero</option>';
        return;
    }

    fetch(`{{ url('/api/sububicaciones') }}?bodega_id=${bodegaId}`)
        .then(r => r.json())
        .then(data => {
            subSelect.innerHTML = '<option value="">Sin sububicacion</option>';
            data.forEach(s => {
                subSelect.innerHTML += `<option value="${s.id}">${s.nombre} (${s.tipo})</option>`;
            });
        });
});
</script>
@endpush
