<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;
class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Clientes = [
            [
                'dni'=>'74902632',
                'nombre'=>'claver',
                'numero'=>'923216654',
                'user_id'=>1,
            ],
            [
                'dni'=>'09343277',
                'nombre'=>'carlos',
                'numero'=>'945432312',
                'user_id'=>2,
            ],
        ];
        foreach ($Clientes as $data) {
            Cliente::create($data);
        }
    }
}
