<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'nombre_del_articulo',
        'contenido',
        'autor',
        'categoria'
    ];
}