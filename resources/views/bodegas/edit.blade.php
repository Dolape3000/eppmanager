@extends('layouts.app')

@section('title', 'Editar Bodega - EPP Manager')
@section('header', 'Editar Bodega')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-pencil me-1"></i> Editar: {{ $bodega->nombre }}</h6></div>
            <div class="card-body">
                <form action="{{ route('bodegas.update', $bodega) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $bodega->nombre) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Direccion</label>
                        <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $bodega->direccion) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripcion</label>
                        <textarea name="descripcion" class="form-control" rows="2">{{ old('descripcion', $bodega->descripcion) }}</textarea>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="hidden" name="activo" value="0">
                        <input type="checkbox" class="form-check-input" name="activo" value="1" id="activo" {{ old('activo', $bodega->activo) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo">Activa</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Actualizar</button>
                        <a href="{{ route('bodegas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
