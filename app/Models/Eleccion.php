<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eleccion extends Model
{
    protected $table = 'elecciones';
    protected $primaryKey = 'idEleccion';  // clave primaria de tu tabla
    protected $casts = [
        'fecha' => 'date',
        'horainicio' => 'string',
        'horafin' => 'string',
        'estado' => 'string',
    ];

    
    public $timestamps = false; // si no usas campos created_at y updated_at
}