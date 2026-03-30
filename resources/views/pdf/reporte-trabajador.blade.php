<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Trabajador - {{ $trabajador->nombre_completo }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #0d6efd; padding-bottom: 8px; }
        .header h1 { font-size: 18px; margin: 0; color: #0d6efd; }
        .header p { margin: 2px 0; color: #666; font-size: 10px; }
        .info-table { width: 100%; margin-bottom: 10px; }
        .info-table td { padding: 2px 6px; }
        .info-table .label { font-weight: bold; color: #555; }
        table.items { width: 100%; border-collapse: collapse; margin: 8px 0; }
        table.items th { background: #0d6efd; color: #fff; padding: 5px 6px; text-align: left; font-size: 10px; }
        table.items td { padding: 4px 6px; border-bottom: 1px solid #eee; font-size: 10px; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #eee; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE ASIGNACIONES POR TRABAJADOR</h1>
        <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Trabajador:</td><td>{{ $trabajador->nombre_completo }}</td>
            <td class="label">RUT:</td><td>{{ $trabajador->rut ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Cargo:</td><td>{{ $trabajador->cargo ?? '-' }}</td>
            <td class="label">Area:</td><td>{{ $trabajador->area ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Total asignaciones:</td><td colspan="3">{{ $asignaciones->count() }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr><th>Codigo</th><th>Fecha</th><th>EPP</th><th>Cant.</th><th>Devuelto</th><th>Estado</th><th>Entregado por</th></tr>
        </thead>
        <tbody>
            @foreach($asignaciones as $asig)
                @foreach($asig->detalles as $det)
                <tr>
                    @if($loop->first)
                    <td>{{ $asig->codigo }}</td>
                    <td>{{ $asig->fecha_entrega->format('d/m/Y') }}</td>
                    @else
                    <td></td><td></td>
                    @endif
                    <td>{{ $det->epp->nombre }}</td>
                    <td>{{ $det->cantidad }}</td>
                    <td>{{ $det->cantidad_devuelta }}</td>
                    @if($loop->first)
                    <td>{{ ucfirst($asig->estado) }}</td>
                    <td>{{ $asig->usuario->nombre ?? '-' }}</td>
                    @else
                    <td></td><td></td>
                    @endif
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="footer">EPP Manager - Reporte generado automaticamente</div>
</body>
</html>
