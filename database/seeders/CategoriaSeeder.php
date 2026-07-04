<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        // Array con los tipos de categorías
        $tipos = ['poleras', 'pantalones', 'polos', 'shorts'];

        foreach ($tipos as $tipo) {
            $categoria = new Categoria();
            $categoria->tipo = $tipo;
            $categoria->save();
        }
    }
}
