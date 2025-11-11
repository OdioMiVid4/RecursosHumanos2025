<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    use HasFactory;

    protected $table = 'cargo';
    protected $primaryKey = 'id_cargo';
    protected $fillable = ['nombre', 'descripcion'];


    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'id_cargo','id_cargo');
    }
}
