@extends('layouts.app')

@section('title', 'Editar Trabajador - EPP Manager')
@section('header', 'Editar Trabajador')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-pencil me-1"></i> Editar: {{ $trabajador->nombre_completo }}</h6></div>
            <div class="card-body">
                <form action="{{ route('trabajadores.update', $trabajador) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">RUT</label>
                            <input type="text" name="rut" class="form-control" value="{{ old('rut', $trabajador->rut) }}">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $trabajador->nombre) }}" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="apellido" class="form-control" value="{{ old('apellido', $trabajador->apellido) }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Cargo</label>
                            <input type="text" name="cargo" class="form-control" value="{{ old('cargo', $trabajador->cargo) }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Area</label>
                            <input type="text" name="area" class="form-control" value="{{ old('area', $trabajador->area) }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $trabajador->email) }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Telefono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $trabajador->telefono) }}">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="activo" value="0">
                                <input type="checkbox" class="form-check-input" name="activo" value="1" id="activo" {{ old('activo', $trabajador->activo) ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo">Activo</label>
                            </div>
                            @if($trabajador->tieneAsignacionesActivas())
                            <small class="text-warning"><i class="bi bi-exclamation-triangle"></i> Este trabajador tiene EPP activos asignados. No puede ser desactivado.</small>
                            @endif
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Actualizar</button>
                        <a href="{{ route('trabajadores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
