<?php

namespace Tests\Feature;

use App\Http\Controllers\KardexController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KardexControllerTest extends TestCase
{
    public function test_it_calculates_running_balance_from_adjustments_and_movements(): void
    {
        $purchase = (object) [
            'id_movimiento' => 6,
            'id_producto' => 2,
            'transaccion' => 'Compra',
            'fecha' => '2026-12-26',
            'descripcion' => 'Compra de producto',
            'entrada' => 1,
            'salida' => null,
            'saldo' => 105,
            'precio_total' => '11.00',
            'subtotal' => '11.00',
        ];
        $adjustment = (object) [
            'id_movimiento' => 2,
            'id_producto' => 2,
            'transaccion' => 'Ajuste',
            'fecha' => '2026-12-26',
            'descripcion' => 'Ajuste de producto',
            'entrada' => null,
            'salida' => null,
            'saldo' => 105,
            'precio_total' => '99.99',
            'subtotal' => '10498.95',
        ];

        DB::shouldReceive('select')
            ->once()
            ->with('CALL sp_producto_kardex()')
            ->andReturn([]);
        DB::shouldReceive('select')
            ->once()
            ->with('CALL sp_show_producto_kardex(?)', [2])
            ->andReturn([$purchase, $adjustment]);

        $view = (new KardexController())->index(Request::create('/kardex', 'GET', ['product' => 2]));
        $movimientos = $view->getData()['movimientos'];

        $this->assertSame(105, $movimientos[0]->saldo);
        $this->assertSame(106, $movimientos[1]->saldo);
        $this->assertSame('11.00', $movimientos[1]->precio_total);
        $this->assertSame('11.00', $movimientos[1]->subtotal);
    }

    public function test_it_keeps_service_balances_null_and_treats_old_sale_cancellations_as_entries(): void
    {
        $serviceOpening = (object) [
            'id_movimiento' => 1,
            'id_producto' => 3,
            'transaccion' => 'Apertura',
            'fecha' => '2026-12-26',
            'descripcion' => 'Apertura de servicio',
            'entrada' => null,
            'salida' => null,
            'saldo' => null,
        ];
        $serviceSale = (object) [
            'id_movimiento' => 2,
            'id_producto' => 3,
            'transaccion' => 'Venta',
            'fecha' => '2026-12-26',
            'descripcion' => 'Venta de servicio',
            'entrada' => null,
            'salida' => 1,
            'saldo' => null,
        ];
        $cancellation = (object) [
            'id_movimiento' => 4,
            'id_producto' => 2,
            'transaccion' => 'Venta',
            'fecha' => '2026-12-26',
            'descripcion' => 'Anular venta de producto. Boleta: AA001-0000001',
            'entrada' => null,
            'salida' => 2,
            'saldo' => 107,
        ];
        $adjustment = (object) [
            'id_movimiento' => 3,
            'id_producto' => 2,
            'transaccion' => 'Ajuste',
            'fecha' => '2026-12-26',
            'descripcion' => 'Ajuste de producto',
            'entrada' => null,
            'salida' => null,
            'saldo' => 105,
        ];

        DB::shouldReceive('select')
            ->once()
            ->with('CALL sp_producto_kardex()')
            ->andReturn([]);
        DB::shouldReceive('select')
            ->once()
            ->with('CALL sp_show_producto_kardex(?)', [3])
            ->andReturn([$serviceOpening, $serviceSale]);

        $serviceView = (new KardexController())->index(Request::create('/kardex', 'GET', ['product' => 3]));
        $serviceMovimientos = $serviceView->getData()['movimientos'];

        $this->assertNull($serviceMovimientos[0]->saldo);
        $this->assertNull($serviceMovimientos[1]->saldo);

        DB::shouldReceive('select')
            ->once()
            ->with('CALL sp_producto_kardex()')
            ->andReturn([]);
        DB::shouldReceive('select')
            ->once()
            ->with('CALL sp_show_producto_kardex(?)', [2])
            ->andReturn([$cancellation, $adjustment]);

        $cancellationView = (new KardexController())->index(Request::create('/kardex', 'GET', ['product' => 2]));
        $cancellationMovimientos = $cancellationView->getData()['movimientos'];

        $this->assertSame(2, $cancellationMovimientos[1]->entrada);
        $this->assertNull($cancellationMovimientos[1]->salida);
        $this->assertSame(107, $cancellationMovimientos[1]->saldo);
    }
}
