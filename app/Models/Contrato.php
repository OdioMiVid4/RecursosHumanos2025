<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    use HasFactory;

    protected $table = 'contrato';
    protected $primaryKey = 'id_contrato';
    protected $fillable = [
        'fecha_inicio',
        'fecha_final',
        'sueldo',
        'tipo_contrato',
        'id_empleado',
        'id_cargo',
    ];


    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado','id_empleado');
    }

    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'id_cargo','id_cargo');
    }
}
