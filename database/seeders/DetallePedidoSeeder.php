<?php

namespace Database\Seeders;

use App\Models\DetallePedido;
use Illuminate\Database\Seeder;

class DetallePedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $detallePedidos = [
            [
                'pedido_id' => 1,
                'producto_id' => 1,
                'cantidad' => 1,
                'precio_unitario' => 199.00,
                'subtotal'=>199.00,
            ],
            [
                'pedido_id' => 1,
                'producto_id' => 8,
                'cantidad' => 1,
                'precio_unitario' => 129.00,
                'subtotal'=>129.00,
            ],
            [
                'pedido_id' => 2,
                'producto_id' => 15,
                'cantidad' => 1,
                'precio_unitario' => 69.00,
                'subtotal'=>69.00,
            ],
        ];

        foreach ($detallePedidos as $data) {
            DetallePedido::create($data);
        }
    }
}
