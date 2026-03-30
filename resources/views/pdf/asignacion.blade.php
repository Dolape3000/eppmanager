<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignacion {{ $asignacion->codigo }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; }
        .header h1 { font-size: 20px; margin: 0; color: #0d6efd; }
        .header p { margin: 2px 0; color: #666; font-size: 11px; }
        .info-section { margin-bottom: 15px; }
        .info-section h3 { font-size: 13px; color: #0d6efd; margin-bottom: 5px; border-bottom: 1px solid #eee; padding-bottom: 3px; }
        .info-table { width: 100%; margin-bottom: 10px; }
        .info-table td { padding: 3px 8px; vertical-align: top; }
        .info-table .label { font-weight: bold; color: #555; width: 140px; }
        table.items { width: 100%; border-collapse: collapse; margin: 10px 0; }
        table.items th { background: #0d6efd; color: #fff; padding: 6px 8px; text-align: left; font-size: 11px; }
        table.items td { padding: 5px 8px; border-bottom: 1px solid #eee; font-size: 11px; }
        table.items tr:nth-child(even) { background: #f8f9fa; }
        .firma-section { margin-top: 30px; text-align: center; }
        .firma-section img { max-height: 80px; border-bottom: 1px solid #333; }
        .firma-section .firma-label { margin-top: 5px; font-size: 10px; color: #666; }
        .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #999; border-top: 1px solid #eee; padding-top: 8px; }
        .two-col { width: 100%; }
        .two-col td { width: 50%; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <h1>COMPROBANTE DE ENTREGA DE EPP</h1>
        <p>{{ $asignacion->empresa->nombre ?? 'EPP Manager' }}</p>
        <p>Codigo: <strong>{{ $asignacion->codigo }}</strong></p>
    </div>

    <table class="two-col">
        <tr>
            <td>
                <div class="info-section">
                    <h3>Datos del Trabajador</h3>
                    <table class="info-table">
                        <tr><td class="label">Nombre:</td><td>{{ $asignacion->trabajador->nombre_completo }}</td></tr>
                        <tr><td class="label">RUT:</td><td>{{ $asignacion->trabajador->rut ?? '-' }}</td></tr>
                        <tr><td class="label">Cargo:</td><td>{{ $asignacion->trabajador->cargo ?? '-' }}</td></tr>
                        <tr><td class="label">Area:</td><td>{{ $asignacion->trabajador->area ?? '-' }}</td></tr>
                    </table>
                </div>
            </td>
            <td>
                <div class="info-section">
                    <h3>Datos de la Entrega</h3>
                    <table class="info-table">
                        <tr><td class="label">Fecha Entrega:</td><td>{{ $asignacion->fecha_entrega->format('d/m/Y') }}</td></tr>
                        <tr><td class="label">Entregado por:</td><td>{{ $asignacion->usuario->nombre_completo ?? '-' }}</td></tr>
                        <tr><td class="label">Estado:</td><td>{{ ucfirst($asignacion->estado) }}</td></tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <div class="info-section">
        <h3>Equipos de Proteccion Personal Entregados</h3>
        <table class="items">
            <thead>
                <tr>
                    <th>#</th>
                    <th>EPP</th>
                    <th>Marca/Modelo</th>
                    <th>Lote</th>
                    <th>Vencimiento</th>
                    <th>Cantidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach($asignacion->detalles as $i => $det)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $det->epp->nombre }}</td>
                    <td>{{ $det->epp->marca ?? '-' }} {{ $det->epp->modelo ? '/ ' . $det->epp->modelo : '' }}</td>
                    <td>{{ $det->lote->codigo_lote ?? '-' }}</td>
                    <td>{{ $det->lote && $det->lote->fecha_vencimiento ? $det->lote->fecha_vencimiento->format('d/m/Y') : '-' }}</td>
                    <td>{{ $det->cantidad }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($asignacion->observaciones)
    <div class="info-section">
        <h3>Observaciones</h3>
        <p>{{ $asignacion->observaciones }}</p>
    </div>
    @endif

    <div class="firma-section">
        @if($asignacion->firma_trabajador)
        <img src="{{ storage_path('app/public/' . $asignacion->firma_trabajador) }}" alt="Firma">
        @else
        <div style="border-bottom: 1px solid #333; width: 250px; margin: 30px auto 0;"></div>
        @endif
        <div class="firma-label">Firma del Trabajador</div>
        <div class="firma-label">{{ $asignacion->trabajador->nombre_completo }}</div>
    </div>

    <div class="footer">
        Documento generado por EPP Manager el {{ now()->format('d/m/Y H:i') }} | {{ $asignacion->empresa->nombre ?? '' }}
    </div>
</body>
</html>
