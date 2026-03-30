@extends('layouts.app')

@section('title', 'Nuevo Trabajador - EPP Manager')
@section('header', 'Nuevo Trabajador')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent"><h6 class="mb-0"><i class="bi bi-person-plus me-1"></i> Nuevo Trabajador</h6></div>
            <div class="card-body">
                <form action="{{ route('trabajadores.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">RUT</label>
                            <input type="text" name="rut" class="form-control" value="{{ old('rut') }}" placeholder="12.345.678-9">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Apellido <span class="text-danger">*</span></label>
                            <input type="text" name="apellido" class="form-control" value="{{ old('apellido') }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Cargo</label>
                            <input type="text" name="cargo" class="form-control" value="{{ old('cargo') }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Area</label>
                            <input type="text" name="area" class="form-control" value="{{ old('area') }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Telefono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar</button>
                        <a href="{{ route('trabajadores.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
