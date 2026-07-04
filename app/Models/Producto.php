<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{

    use HasFactory;
    protected $fillable = ['nombre', 'categoria_id', 'precio'];
    

    public function categoria()
    {
        return $this->belongsTo('App\Models\Categoria');
    }

    public function inventario()
    {
        return $this->hasMany('App\Models\Inventario');
    }

    //relacion muchos a muchos

    public function pedido()
    {
        return $this->belongsToMany('App\Models\Pedido');
    }

    public function carritos()
    {
        return $this->hasMany('App\Models\Carrito');
    }
    public function imagenes()
    {
        return $this->hasMany('App\Models\Imagen');
    }
}
