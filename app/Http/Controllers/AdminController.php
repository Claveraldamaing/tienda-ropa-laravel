<?php

namespace App\Http\Controllers;
use App\Models\Pedido;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        $pedidos = Pedido::with('cliente', 'metodo_pago')->orderBy('id', 'desc')->get();
        return view('admin.index', compact('pedidos'));
    }
    
    public function show($id)
    {
        // Obtener los detalles del pedido específico
        $detalle_pedidos = \App\Models\DetallePedido::where('pedido_id', $id)->get();
    
        // Retornar la vista con los datos
        return view('admin.detallepedido', compact('detalle_pedidos'));
    }
    

    
}
