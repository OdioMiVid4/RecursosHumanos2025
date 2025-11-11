<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleado';
    protected $primaryKey = 'id_empleado';
    protected $fillable = [
        'nro_documento',
        'nombre',
        'apellido',
        'fecha_nacimiento',
        'correo',
        'telefono',
        'direccion',
        'observaciones',
        'estado',
        'id_tipo_documento',
        'id_genero',
    ];


    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'id_tipo_documento', 'id_tipo_documento');
    }

    public function genero()
    {
        return $this->belongsTo(Genero::class, 'id_genero', 'id_genero');
    }

    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'id_empleado', 'id_empleado');
    }
}
