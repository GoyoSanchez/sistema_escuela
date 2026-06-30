<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carnet extends Model
{
    use HasFactory;

protected $table = 'carnets';

    /**
     * Atributos asignables masivamente.
     */
    protected $fillable = [
        'tipo', 'cedula', 'numero_carnet', 'foto',
        'fecha_emision', 'fecha_vencimiento', 'emitido_por', 'activo'
    ];

    /**
     * Relación: un carnet pertenece a un estudiante (si tipo = 'estudiante').
     */
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'cedula', 'cedula');
    }

    /**
     * Relación: un carnet pertenece a un trabajador (si tipo = 'personal').
     */
    public function personal()
    {
        return $this->belongsTo(Personal::class, 'cedula', 'cedula');
    }
}