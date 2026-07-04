<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run()
    {
        // Aquí especificas manualmente la categoría para cada producto
        $productos = [
            [
                'nombre' => 'STREETWEAR',        
                'categoria_id' => 1,
                'precio' => 199.00, 
            ],
            [
                'nombre' => 'SOMBRA HOODIE',
                
                'categoria_id' => 1, 
                'precio' => 199.00,
            ],
            [
                'nombre' => 'HOODIE REBEL',           
                'categoria_id' => 1,
                'precio' => 199.00,
            ],
            [
                'nombre' => 'RED GRAFFITI',              
                'categoria_id' => 1, 
                'precio' => 199.00,
            ],
            [
                'nombre' => 'BLACK CHAOS',               
                'categoria_id' => 2, 
                'precio' => 129.00,
            ],
            [
                'nombre' => 'URBAN CAMO',               
                'categoria_id' => 2, 
                'precio' => 129.00,
            ],
            [
                'nombre' => 'DESERT DRIFTK',               
                'categoria_id' => 2, 
                'precio' => 129.00,
            ],
            [
                'nombre' => 'URBAN GRAFFITI',               
                'categoria_id' => 2, 
                'precio' => 129.00,
            ],
            [
                'nombre' => 'WHITE NOISE',               
                'categoria_id' => 3, 
                'precio' => 59.00,
            ],
            [
                'nombre' => 'GREEN PULSE',               
                'categoria_id' => 3, 
                'precio' => 59.00,
            ],
            [
                'nombre' => 'LOOSE VIBE',               
                'categoria_id' => 3, 
                'precio' => 59.00,
            ],
            [
                'nombre' => 'GRAFFITI FOREST',               
                'categoria_id' => 4, 
                'precio' => 69.00,
            ],
            [
                'nombre' => 'NOCHE NEÓN',               
                'categoria_id' => 4, 
                'precio' => 69.00,
            ],
            [
                'nombre' => 'CREAM COMFORT',               
                'categoria_id' => 4, 
                'precio' => 69.00,
            ],
            [
                'nombre' => 'URBAN SHADE',               
                'categoria_id' => 4, 
                'precio' => 69.00,
            ],
            
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
