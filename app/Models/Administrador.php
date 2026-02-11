<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    //modelo administrador
    protected $table = 'administradores';
    protected $primaryKey = 'idadministrador';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'email',
        'usuario',
        'password'
    ];

    protected $hidden = [
        'password',
    ];
}
