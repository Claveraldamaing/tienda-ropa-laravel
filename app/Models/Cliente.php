<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\FuncCall;

class Cliente extends Model
{
    use HasFactory;
    protected $fillable = ['dni', 'nombre', 'numero','fecha_registro','user_id'];

    public function user(){
        return $this->belongsTo('App\Models\User','user_id');
    }

    public function pedidos(){
        return $this->hasMany('App\Models\Pedido', 'cliente_id');
    }

    public function carritos()
    {
        return $this->hasMany('App\Models\Carrito', 'cliente_id');
    }
}
