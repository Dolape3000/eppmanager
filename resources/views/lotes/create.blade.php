@extends('layouts.app')

@section('title', 'Agregar Stock - EPP Manager')
@section('header', 'Agregar Stock')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <h6 class="mb-0"><i class="bi bi-plus-circle me-1"></i> Agregar Stock: {{ $epp->nombre }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('lotes.store', $epp) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Codigo de Lote</label>
                            <input type="text" name="codigo_lote" class="form-control" value="{{ old('codigo_lote') }}" placeholder="Dejar vacio para autogenerar">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                            <input type="number" name="cantidad" class="form-control" value="{{ old('cantidad') }}" min="1" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Fecha de Ingreso <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_ingreso" class="form-control" value="{{ old('fecha_ingreso', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Fecha de Vencimiento</label>
                            <input type="date" name="fecha_vencimiento" class="form-control" value="{{ old('fecha_vencimiento') }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Proveedor</label>
                            <input type="text" name="proveedor" class="form-control" value="{{ old('proveedor') }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Numero de Factura</label>
                            <input type="text" name="numero_factura" class="form-control" value="{{ old('numero_factura') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones" class="form-control" rows="2">{{ old('observaciones') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label"><i class="bi bi-paperclip me-1"></i>Adjuntar Factura (PDF/Imagen)</label>
                            <input type="file" name="factura" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Max. 10MB - Formatos: PDF, JPG, PNG</small>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-plus-lg"></i> Registrar Ingreso</button>
                        <a href="{{ route('epp.show', $epp) }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
