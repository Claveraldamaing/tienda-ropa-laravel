<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Metodo_Pago;
class MetodoPagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Pago= [
            [
                'tipo_pago' => 'tarjeta credito',
            ],
            [
                'tipo_pago' => 'tarjeta debito',
            ],
            [
                'tipo_pago' => 'billetera virtual',
            ],

        ];
        foreach ($Pago as $data) {
            Metodo_Pago::create($data);
        }
    }
}

