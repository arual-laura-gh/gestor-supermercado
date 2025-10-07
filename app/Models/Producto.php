<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model

{
    use HasFactory;
protected $fillable = [
'nombre',
'marca',
'precio',
'stock',
'imagen',
// No incluimos 'id', 'created_at', 'updated_at' porque Laravel los gestiona solo.
];
protected $hidden = [
// 'alguna_clave_secreta'
];
protected $casts = [
'precio' => 'decimal:2', // Asegura que el precio siempre se trate como un decimal con 2
];
}



