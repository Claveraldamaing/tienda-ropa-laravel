<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Metodo_Pago extends Model
{
    protected $table = 'metodo_pagos';
    protected $fillable = ['tipo_pago'];
    public function pedido()
    {
        return $this->hasMany('App\Models\Pedido' ,'metodo_pago_id');
    }
}
