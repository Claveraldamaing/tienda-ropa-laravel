<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pedido;
class PedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pedidos = [
            [
                'cliente_id'=>1,
                'direccion'=>'jose vasconcellos 995',
                'metodo_pago_id'=>3,
                'monto_total'=>328.00,               
            ],
            [
                'cliente_id'=>2,
                'direccion'=>'jose artigas 884',
                'metodo_pago_id'=>2,
                'monto_total'=>69.00,               
            ],
        ];
        foreach ($pedidos as $data) {
            Pedido::create($data);
        }
    }
}
