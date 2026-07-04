<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedido';

    // Columnas que se pueden asignar masivamente
    protected $fillable = ['pedido_id', 'producto_id', 'cantidad', 'precio_unitario', 'subtotal'];

    // Relación con el modelo Pedido
    public function pedido()
    {
        return $this->belongsTo('App\Models\Pedido', 'pedido_id');
    }

    // Relación con el modelo Producto
    public function producto()
    {
        return $this->belongsTo('App\Models\Producto', 'producto_id');
    }
}
