<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;
    protected $table = 'employees';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'puesto',
        'fecha_ingreso',
    ];

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'empleado_id');
    }
}
