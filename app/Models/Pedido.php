<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = ['cliente_id', 'direccion','metodo_pago_id','monto_total','fecha_pedido'];
    
    // Relación muchos a uno con clientes
    public function cliente()
    {
        return $this->belongsTo('App\Models\Cliente','cliente_id');
    }

    // Relación muchos a uno con metodo_pagos
    public function metodo_pago()
    {
        return $this->belongsTo('App\Models\Metodo_Pago', 'metodo_pago_id');
    }

    //relacion muchos a muchos

    public function producto()
    {
        return $this->belongsToMany('App\Models\Producto','pedido_producto', 'pedido_id', 'producto_id');
    }
}
