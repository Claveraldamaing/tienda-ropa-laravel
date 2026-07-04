<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use PhpParser\Builder\Function_;
use PhpParser\Node\Expr\FuncCall;

class ProductController extends Controller
{

    public function principal(){
        return view('welcome');
    }

    public function prendas(){
        return view('productos.prendas');
    }


    public function index()
    {
        $productos = Producto::with('imagenes')->paginate(6);
        return view('productos.compras',compact('productos'));
    }


    public function show(string $id)
    {
        $producto = Producto::findOrFail($id);
        return view('productos.prendas', compact('producto'));
    }


    public function carrito(){
        return view('productos.carrito');
    }


    public function agregarcarrito(Request $request)
    {
        // Recupera el producto desde la base de datos usando el ID
        $producto = Producto::with('imagenes')->findOrFail($request->id);
        
        // Obtén la primera imagen del producto o usa una imagen por defecto
        $imagenUrl = $producto->imagenes->isNotEmpty() 
            ? $producto->imagenes->first()->url 
            : 'imagenes/default.png';

        // Define el producto a agregar al carrito
        $productoCarrito = [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'precio' => $producto->precio,
            'cantidad' => $request->cantidad,
            'subtotal' => $producto->precio * $request->cantidad,
            'imagen' => $imagenUrl // Asocia la URL de la imagen
        ];

        // Obtén el carrito actual de la sesión
        $carrito = Session::get('carrito', []);

        // Agrega el producto al carrito
        $carrito[] = $productoCarrito;

        // Guarda el carrito actualizado en la sesión
        Session::put('carrito', $carrito);

        return redirect()->route('productos.carrito'); // Redirige a la vista del carrito
    }

    
    
    public function eliminarCarrito(Request $request)
    {
        $index = $request->input('index');

        // Obtén el carrito actual de la sesión
        $carrito = Session::get('carrito', []);

        // Elimina el producto del carrito en la posición especificada
        if (isset($carrito[$index])) {
            unset($carrito[$index]);
        }

        // Reindexa el arreglo para evitar huecos en los índices
        $carrito = array_values($carrito);

        // Guarda el carrito actualizado en la sesión
        Session::put('carrito', $carrito);

        return redirect()->route('productos.carrito'); // Redirige a la vista del carrito
    }
}

