@extends('layouts.app')

@section('title', 'Categorias - EPP Manager')
@section('header', 'Categorias')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h5 class="mb-0">Categorias de EPP</h5>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva Categoria</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Descripcion</th>
                        <th>EPP</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categorias as $cat)
                    <tr>
                        <td class="fw-semibold">{{ $cat->nombre }}</td>
                        <td><small class="text-muted">{{ Str::limit($cat->descripcion, 50) }}</small></td>
                        <td><span class="badge bg-secondary">{{ $cat->epps_count }}</span></td>
                        <td><span class="badge {{ $cat->activo ? 'bg-success' : 'bg-secondary' }}">{{ $cat->activo ? 'Activa' : 'Inactiva' }}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @if(!$cat->tieneEppsAsociados())
                                <a href="{{ route('categorias.edit', $cat) }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('categorias.destroy', $cat) }}" method="POST" onsubmit="return confirm('Eliminar esta categoria?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                                @else
                                <span class="badge bg-info">Con EPP</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No hay categorias registradas</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $categorias->links() }}</div>
@endsection
