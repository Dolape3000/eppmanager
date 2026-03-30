@extends('layouts.app')

@section('title', 'Nueva Asignacion - EPP Manager')
@section('header', 'Nueva Asignacion')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <h6 class="mb-0"><i class="bi bi-clipboard-plus me-1"></i> Nueva Asignacion de EPP</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('asignaciones.store') }}" method="POST" id="asignacionForm">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Trabajador <span class="text-danger">*</span></label>
                            <select name="trabajador_id" class="form-select" required>
                                <option value="">Seleccionar trabajador...</option>
                                @foreach($trabajadores as $t)
                                    <option value="{{ $t->id }}" {{ old('trabajador_id') == $t->id ? 'selected' : '' }}>
                                        {{ $t->nombre_completo }} {{ $t->rut ? '(' . $t->rut . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Fecha Entrega <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_entrega" class="form-control" value="{{ old('fecha_entrega', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Observaciones</label>
                            <input type="text" name="observaciones" class="form-control" value="{{ old('observaciones') }}">
                        </div>
                    </div>

                    <!-- Items EPP -->
                    <h6 class="border-bottom pb-2 mb-3"><i class="bi bi-box-seam me-1"></i> EPP a Asignar</h6>
                    <div id="itemsContainer">
                        <div class="row g-2 mb-2 item-row align-items-end">
                            <div class="col-12 col-md-5">
                                <label class="form-label">EPP <span class="text-danger">*</span></label>
                                <select name="items[0][epp_id]" class="form-select epp-select" required>
                                    <option value="">Seleccionar EPP...</option>
                                    @foreach($epps as $epp)
                                        <option value="{{ $epp->id }}" data-stock="{{ $epp->stock_actual }}">
                                            {{ $epp->nombre }} (Stock: {{ $epp->stock_actual }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                                <input type="number" name="items[0][cantidad]" class="form-control" min="1" required>
                            </div>
                            <div class="col-6 col-md-4">
                                <label class="form-label">Lote (auto FEFO si vacio)</label>
                                <select name="items[0][lote_id]" class="form-select lote-select">
                                    <option value="">Auto (FEFO)</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-1">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-item" style="display:none;"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm mb-4" id="addItem">
                        <i class="bi bi-plus-lg"></i> Agregar EPP
                    </button>

                    <!-- Firma Digital -->
                    <h6 class="border-bottom pb-2 mb-3"><i class="bi bi-pen me-1"></i> Firma del Trabajador</h6>
                    <div class="firma-container mb-3" style="max-width: 500px;">
                        <canvas id="firmaCanvas" width="500" height="200"></canvas>
                    </div>
                    <input type="hidden" name="firma" id="firmaInput">
                    <button type="button" class="btn btn-outline-secondary btn-sm mb-4" id="limpiarFirma">
                        <i class="bi bi-eraser"></i> Limpiar Firma
                    </button>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Registrar Asignacion</button>
                        <a href="{{ route('asignaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Items management
let itemCount = 1;
document.getElementById('addItem').addEventListener('click', function() {
    const container = document.getElementById('itemsContainer');
    const html = `
        <div class="row g-2 mb-2 item-row align-items-end">
            <div class="col-12 col-md-5">
                <select name="items[${itemCount}][epp_id]" class="form-select epp-select" required>
                    <option value="">Seleccionar EPP...</option>
                    @foreach($epps as $epp)
                    <option value="{{ $epp->id }}" data-stock="{{ $epp->stock_actual }}">{{ $epp->nombre }} (Stock: {{ $epp->stock_actual }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="number" name="items[${itemCount}][cantidad]" class="form-control" min="1" required placeholder="Cant.">
            </div>
            <div class="col-6 col-md-4">
                <select name="items[${itemCount}][lote_id]" class="form-select lote-select">
                    <option value="">Auto (FEFO)</option>
                </select>
            </div>
            <div class="col-12 col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-item"><i class="bi bi-trash"></i></button>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    itemCount++;
    updateRemoveButtons();
});

document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-item')) {
        e.target.closest('.item-row').remove();
        updateRemoveButtons();
    }
});

function updateRemoveButtons() {
    const rows = document.querySelectorAll('.item-row');
    rows.forEach((row, i) => {
        const btn = row.querySelector('.remove-item');
        btn.style.display = rows.length > 1 ? 'block' : 'none';
    });
}

// Load lotes when EPP is selected
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('epp-select')) {
        const eppId = e.target.value;
        const row = e.target.closest('.item-row');
        const loteSelect = row.querySelector('.lote-select');
        loteSelect.innerHTML = '<option value="">Auto (FEFO)</option>';

        if (eppId) {
            fetch(`/api/epp/${eppId}/stock`)
                .then(r => r.json())
                .then(data => {
                    if (data.lotes) {
                        data.lotes.forEach(l => {
                            const lote = l.lote;
                            const venc = lote.fecha_vencimiento ? ` - Vence: ${lote.fecha_vencimiento}` : '';
                            loteSelect.innerHTML += `<option value="${lote.id}">${lote.codigo_lote} (Disp: ${lote.cantidad_actual}${venc})</option>`;
                        });
                    }
                });
        }
    }
});

// Firma digital
const canvas = document.getElementById('firmaCanvas');
const ctx = canvas.getContext('2d');
let drawing = false;

function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const scaleX = canvas.width / rect.width;
    const scaleY = canvas.height / rect.height;
    if (e.touches) {
        return {
            x: (e.touches[0].clientX - rect.left) * scaleX,
            y: (e.touches[0].clientY - rect.top) * scaleY
        };
    }
    return {
        x: (e.clientX - rect.left) * scaleX,
        y: (e.clientY - rect.top) * scaleY
    };
}

canvas.addEventListener('mousedown', (e) => { drawing = true; const p = getPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
canvas.addEventListener('mousemove', (e) => { if (!drawing) return; const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); });
canvas.addEventListener('mouseup', () => { drawing = false; updateFirma(); });
canvas.addEventListener('mouseleave', () => { drawing = false; });

canvas.addEventListener('touchstart', (e) => { e.preventDefault(); drawing = true; const p = getPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
canvas.addEventListener('touchmove', (e) => { e.preventDefault(); if (!drawing) return; const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); });
canvas.addEventListener('touchend', () => { drawing = false; updateFirma(); });

function updateFirma() {
    document.getElementById('firmaInput').value = canvas.toDataURL('image/png');
}

document.getElementById('limpiarFirma').addEventListener('click', function() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    document.getElementById('firmaInput').value = '';
});
</script>
@endpush
