<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Array con los datos de los usuarios
        $usuarios = [
            [
                'name' => 'claver',
                'email' => 'claver@gmail.com',
                'password' => bcrypt('12345'),
            ],
            [
                'name' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('12345'),
                'role'=> 'admin',
            ],
            [
                'name' => 'carlos',
                'email' => 'carlos@gmail.com',
                'password' => bcrypt('12345'),
            ],
            // Agrega más usuarios según sea necesario
        ];

        // Insertar los registros utilizando foreach
        foreach ($usuarios as $data) {
            User::create($data);
        }
    }
}

