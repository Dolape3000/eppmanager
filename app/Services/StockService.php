<?php

namespace App\Services;

use App\Models\Epp;
use App\Models\Lote;
use App\Models\MovimientoStock;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function registrarIngreso(Epp $epp, array $datosLote, int $userId): Lote
    {
        return DB::transaction(function () use ($epp, $datosLote, $userId) {
            $lote = Lote::create([
                'empresa_id' => $epp->empresa_id,
                'epp_id' => $epp->id,
                'codigo_lote' => $datosLote['codigo_lote'],
                'cantidad_inicial' => $datosLote['cantidad'],
                'cantidad_actual' => $datosLote['cantidad'],
                'fecha_ingreso' => $datosLote['fecha_ingreso'] ?? now(),
                'fecha_vencimiento' => $datosLote['fecha_vencimiento'] ?? null,
                'proveedor' => $datosLote['proveedor'] ?? null,
                'numero_factura' => $datosLote['numero_factura'] ?? null,
                'observaciones' => $datosLote['observaciones'] ?? null,
                'estado' => 'activo',
            ]);

            $stockAnterior = $epp->stock_actual;
            $epp->stock_actual += $datosLote['cantidad'];
            $epp->save();

            MovimientoStock::create([
                'empresa_id' => $epp->empresa_id,
                'epp_id' => $epp->id,
                'lote_id' => $lote->id,
                'user_id' => $userId,
                'tipo' => MovimientoStock::TIPO_INGRESO,
                'cantidad' => $datosLote['cantidad'],
                'stock_anterior' => $stockAnterior,
                'stock_posterior' => $epp->stock_actual,
                'descripcion' => 'Ingreso de stock - Lote: ' . $lote->codigo_lote,
                'referencia_tipo' => 'lote',
                'referencia_id' => $lote->id,
            ]);

            return $lote;
        });
    }

    public function seleccionarLoteFefo(Epp $epp, int $cantidad, ?int $bodegaId = null): array
    {
        $query = Lote::where('epp_id', $epp->id)
            ->fefo();

        $lotes = $query->get();
        $seleccion = [];
        $cantidadRestante = $cantidad;

        foreach ($lotes as $lote) {
            if ($cantidadRestante <= 0) {
                break;
            }

            $cantidadDelLote = min($cantidadRestante, $lote->cantidad_actual);
            $seleccion[] = [
                'lote_id' => $lote->id,
                'lote' => $lote,
                'cantidad' => $cantidadDelLote,
            ];
            $cantidadRestante -= $cantidadDelLote;
        }

        return [
            'seleccion' => $seleccion,
            'cantidad_cubierta' => $cantidad - $cantidadRestante,
            'cantidad_faltante' => $cantidadRestante,
        ];
    }

    public function registrarBaja(Epp $epp, Lote $lote, int $cantidad, int $userId, string $descripcion = ''): void
    {
        DB::transaction(function () use ($epp, $lote, $cantidad, $userId, $descripcion) {
            $stockAnterior = $epp->stock_actual;

            $lote->cantidad_actual -= $cantidad;
            if ($lote->cantidad_actual <= 0) {
                $lote->cantidad_actual = 0;
                $lote->estado = 'agotado';
            }
            $lote->save();

            $epp->recalcularStock();

            MovimientoStock::create([
                'empresa_id' => $epp->empresa_id,
                'epp_id' => $epp->id,
                'lote_id' => $lote->id,
                'user_id' => $userId,
                'tipo' => MovimientoStock::TIPO_BAJA,
                'cantidad' => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_posterior' => $epp->stock_actual,
                'descripcion' => $descripcion ?: 'Baja de stock - Lote: ' . $lote->codigo_lote,
            ]);
        });
    }

    public function registrarAsignacion(Epp $epp, Lote $lote, int $cantidad, int $userId, int $asignacionId): void
    {
        DB::transaction(function () use ($epp, $lote, $cantidad, $userId, $asignacionId) {
            $stockAnterior = $epp->stock_actual;

            $lote->cantidad_actual -= $cantidad;
            if ($lote->cantidad_actual <= 0) {
                $lote->cantidad_actual = 0;
                $lote->estado = 'agotado';
            }
            $lote->save();

            $epp->recalcularStock();

            MovimientoStock::create([
                'empresa_id' => $epp->empresa_id,
                'epp_id' => $epp->id,
                'lote_id' => $lote->id,
                'user_id' => $userId,
                'tipo' => MovimientoStock::TIPO_ASIGNACION,
                'cantidad' => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_posterior' => $epp->stock_actual,
                'descripcion' => 'Asignacion de EPP',
                'referencia_tipo' => 'asignacion',
                'referencia_id' => $asignacionId,
            ]);
        });
    }

    public function registrarDevolucion(Epp $epp, ?Lote $lote, int $cantidad, int $userId, int $devolucionId, string $estadoEpp = 'bueno'): void
    {
        DB::transaction(function () use ($epp, $lote, $cantidad, $userId, $devolucionId, $estadoEpp) {
            $stockAnterior = $epp->stock_actual;

            if ($estadoEpp === 'bueno' && $lote) {
                $lote->cantidad_actual += $cantidad;
                if ($lote->estado === 'agotado') {
                    $lote->estado = 'activo';
                }
                $lote->save();
                $epp->recalcularStock();
            }

            MovimientoStock::create([
                'empresa_id' => $epp->empresa_id,
                'epp_id' => $epp->id,
                'lote_id' => $lote?->id,
                'user_id' => $userId,
                'tipo' => MovimientoStock::TIPO_DEVOLUCION,
                'cantidad' => $cantidad,
                'stock_anterior' => $stockAnterior,
                'stock_posterior' => $epp->fresh()->stock_actual,
                'descripcion' => 'Devolucion de EPP - Estado: ' . $estadoEpp,
                'referencia_tipo' => 'devolucion',
                'referencia_id' => $devolucionId,
            ]);
        });
    }
}
