<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte por Fechas</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #333; margin: 0; padding: 15px; }
        .header { text-align: center; margin-bottom: 12px; border-bottom: 2px solid #0d6efd; padding-bottom: 6px; }
        .header h1 { font-size: 16px; margin: 0; color: #0d6efd; }
        .header p { margin: 2px 0; color: #666; font-size: 9px; }
        .resumen { margin-bottom: 10px; }
        .resumen table { width: 100%; }
        .resumen td { text-align: center; padding: 5px; }
        .resumen .value { font-size: 18px; font-weight: bold; }
        .resumen .label { font-size: 9px; color: #666; }
        table.items { width: 100%; border-collapse: collapse; margin: 5px 0; }
        table.items th { background: #0d6efd; color: #fff; padding: 4px 5px; text-align: left; font-size: 9px; }
        table.items td { padding: 3px 5px; border-bottom: 1px solid #eee; font-size: 9px; }
        .footer { margin-top: 15px; text-align: center; font-size: 8px; color: #999; border-top: 1px solid #eee; padding-top: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE DE MOVIMIENTOS POR FECHAS</h1>
        <p>Periodo: {{ $fechaDesde }} al {{ $fechaHasta }} | Generado: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="resumen">
        <table>
            <tr>
                <td><div class="value" style="color: #28a745;">{{ $resumen['ingresos'] }}</div><div class="label">Ingresos</div></td>
                <td><div class="value" style="color: #0d6efd;">{{ $resumen['asignaciones'] }}</div><div class="label">Asignaciones</div></td>
                <td><div class="value" style="color: #17a2b8;">{{ $resumen['devoluciones'] }}</div><div class="label">Devoluciones</div></td>
                <td><div class="value" style="color: #dc3545;">{{ $resumen['bajas'] }}</div><div class="label">Bajas</div></td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr><th>Fecha</th><th>Tipo</th><th>EPP</th><th>Cant.</th><th>Lote</th><th>Usuario</th><th>Descripcion</th></tr>
        </thead>
        <tbody>
            @foreach($movimientos as $mov)
            <tr>
                <td>{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($mov->tipo) }}</td>
                <td>{{ $mov->epp->nombre ?? '-' }}</td>
                <td>{{ $mov->cantidad }}</td>
                <td>{{ $mov->lote->codigo_lote ?? '-' }}</td>
                <td>{{ $mov->usuario->nombre ?? '-' }}</td>
                <td>{{ Str::limit($mov->descripcion, 30) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">EPP Manager - Reporte generado automaticamente</div>
</body>
</html>
