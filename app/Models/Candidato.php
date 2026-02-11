<?php
// App\Models\Candidato.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidato extends Model
{
    protected $table = 'candidatos';
    protected $primaryKey = 'idcandidato';
    public $timestamps = false;

    public function partido()
    {
        return $this->belongsTo(Partido::class, 'idpartido');
    }
}

