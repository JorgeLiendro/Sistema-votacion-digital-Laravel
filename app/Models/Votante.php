<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Votante extends Model
{
    //modelo votante:

    protected $primaryKey = 'ci';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $table = 'votantes';
    public $timestamps = false;
}
