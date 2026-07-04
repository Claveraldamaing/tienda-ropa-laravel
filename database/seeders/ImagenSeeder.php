<?php

namespace Database\Seeders;

use App\Models\Imagen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImagenSeeder extends Seeder
{

    public function run(): void
    {
        // Array con los datos de las imágenes
        $imagenes = [
            [
                'producto_id' => 1,
                'url' => 'imagenes/Poleras/Polera 1.1.png',
            ],
            [
                'producto_id' => 1,
                'url' => 'imagenes/Poleras/Polera 1.2.png',
            ],  
            [
                'producto_id' => 1,
                'url' => 'imagenes/PolerasPolera 1.3.png',
            ],
            [
                'producto_id' => 1,
                'url' => 'imagenes/Poleras/Polera 1.4.png',
            ],
            [
                'producto_id' => 2,
                'url' => 'imagenes/Poleras/Polera 2.1.png',
            ],
            [
                'producto_id' => 2,
                'url' => 'imagenes/Poleras/Polera 2.2.png',
            ],
            [
                'producto_id' => 2,
                'url' => 'imagenes/Poleras/Polera 2.3.png',
            ],
            [
                'producto_id' => 2,
                'url' => 'imagenes/Poleras/Polera 2.4.png',
            ],
            [
                'producto_id' => 3,
                'url' => 'imagenes/Poleras/Polera 3.1.png',
            ],
            [
                'producto_id' => 3,
                'url' => 'imagenes/Poleras/Polera 3.2.png',
            ],
            [
                'producto_id' => 3,
                'url' => 'imagenes/Poleras/Polera 3.3.png',
            ],
            [
                'producto_id' => 3,
                'url' => 'imagenes/Poleras/Polera 3.4.png',
            ],
            [
                'producto_id' => 4,
                'url' => 'imagenes/Poleras/Polera 4.1.png',
            ],
            [
                'producto_id' => 4,
                'url' => 'imagenes/Poleras/Polera 4.2.png',
            ],
            [
                'producto_id' => 4,
                'url' => 'imagenes/Poleras/Polera 4.3.png',
            ],
            [
                'producto_id' => 4,
                'url' => 'imagenes/Poleras/Polera 4.4.png',
            ],
            [
                'producto_id' => 5,
                'url' => 'imagenes/Pantalones/Pantalon 1.1.png',
            ],
            [
                'producto_id' => 5,
                'url' => 'imagenes/Pantalones/Pantalon 1.2.png',
            ],
            [
                'producto_id' => 5,
                'url' => 'imagenes/Pantalones/Pantalon 1.3.png',
            ],
            [
                'producto_id' => 5,
                'url' => 'imagenes/Pantalones/Pantalon 1.4.png',
            ],
            [
                'producto_id' => 6,
                'url' => 'imagenes/Pantalones/Pantalon 2.1.png',
            ],
            [
                'producto_id' => 6,
                'url' => 'imagenes/Pantalones/Pantalon 2.2.png',
            ],
            [
                'producto_id' => 6,
                'url' => 'imagenes/Pantalones/Pantalon 2.3.png',
            ],
            [
                'producto_id' => 6,
                'url' => 'imagenes/Pantalones/Pantalon 2.4.png',
            ],
            [
                'producto_id' => 7,
                'url' => 'imagenes/Pantalones/Pantalon 3.1.png',
            ],
            [
                'producto_id' => 7,
                'url' => 'imagenes/Pantalones/Pantalon 3.2.png',
            ],
            [
                'producto_id' => 7,
                'url' => 'imagenes/Pantalones/Pantalon 3.3.png',
            ],
            [
                'producto_id' => 7,
                'url' => 'imagenes/Pantalones/Pantalon 3.4.png',
            ],
            [
                'producto_id' => 8,
                'url' => 'imagenes/Pantalones/Pantalon 4.1.png',
            ],
            [
                'producto_id' => 8,
                'url' => 'imagenes/Pantalones/Pantalon 4.2.png',
            ],
            [
                'producto_id' => 8,
                'url' => 'imagenes/Pantalones/Pantalon 4.3.png',
            ],
            [
                'producto_id' => 8,
                'url' => 'imagenes/Pantalones/Pantalon 4.4.png',
            ],
            [
                'producto_id' => 9,
                'url' => 'imagenes/Polos/Polo 1.1.png',
            ],
            [
                'producto_id' => 9,
                'url' => 'imagenes/Polos/Polo 1.2.png',
            ],
            [
                'producto_id' => 9,
                'url' => 'imagenes/Polos/Polo 1.3.png',
            ],
            [
                'producto_id' => 9,
                'url' => 'imagenes/Polos/Polo 1.2.png',
            ],
            [
                'producto_id' => 10,
                'url' => 'imagenes/Polos/Polo 2.1.png',
            ],
            [
                'producto_id' => 10,
                'url' => 'imagenes/Polos/Polo 2.2.png',
            ],
            [
                'producto_id' => 10,
                'url' => 'imagenes/Polos/Polo 2.3.png',
            ],
            [
                'producto_id' => 10,
                'url' => 'imagenes/Polos/Polo 2.2.png',
            ],
            [
                'producto_id' => 11,
                'url' => 'imagenes/Polos/Polo 3.1.png',
            ],
            [
                'producto_id' => 11,
                'url' => 'imagenes/Polos/Polo 3.2.png',
            ],
            [
                'producto_id' => 11,
                'url' => 'imagenes/Polos/Polo 3.3.png',
            ],
            [
                'producto_id' => 11,
                'url' => 'imagenes/Polos/Polo 3.2.png',
            ],
            [
                'producto_id' => 12,
                'url' => 'imagenes/Shorts/short 1.1.png',
            ],
            [
                'producto_id' => 12,
                'url' => 'imagenes/Shorts/short 1.2.png',
            ],
            [
                'producto_id' => 12,
                'url' => 'imagenes/Shorts/short 1.3.png',
            ],
            [
                'producto_id' => 12,
                'url' => 'imagenes/Shorts/short 1.4.png',
            ],
            [
                'producto_id' => 13,
                'url' => 'imagenes/Shorts/short 2.1.png',
            ],
            [
                'producto_id' => 13,
                'url' => 'imagenes/Shorts/short 2.2.png',
            ],
            [
                'producto_id' => 13,
                'url' => 'imagenes/Shorts/short 2.1.png',
            ],
            [
                'producto_id' => 13,
                'url' => 'imagenes/Shorts/short 2.2.png',
            ],
            [
                'producto_id' => 14,
                'url' => 'imagenes/Shorts/short 3.1.png',
            ],
            [
                'producto_id' => 14,
                'url' => 'imagenes/Shorts/short 3.2.png',
            ],
            [
                'producto_id' => 14,
                'url' => 'imagenes/Shorts/short 3.1.png',
            ],
            [
                'producto_id' => 14,
                'url' => 'imagenes/Shorts/short 3.2.png',
            ],
            [
                'producto_id' => 15,
                'url' => 'imagenes/Shorts/short 4.1.png',
            ],
            [
                'producto_id' => 15,
                'url' => 'imagenes/Shorts/short 4.2.png',
            ],
            [
                'producto_id' => 15,
                'url' => 'imagenes/Shorts/short 4.1.png',
            ],
            [
                'producto_id' => 15,
                'url' => 'imagenes/Shorts/short 4.2.png',
            ],
        ];

        // Insertar los registros utilizando foreach
        foreach ($imagenes as $data) {
            Imagen::create($data);
        }
    }
}
