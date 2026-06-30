<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    use HasFactory;

    protected $table = 'personal';
    protected $primaryKey = 'id';
    public $timestamps = true;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'cedula', 'nombres', 'apellidos', 'cargo', 'departamento',
        'fecha_ingreso', 'codigo_trabajador', 'foto', 'activo', // ← activo añadido
        'id_estado', 'id_municipio', 'id_parroquia'
    ];

    // ==========================================================
    // RELACIONES
    // ==========================================================
    public function estado()
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'id_municipio', 'id_municipio');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class, 'id_parroquia', 'id');
    }

    // ==========================================================
    // ACCESORES (para mostrar el estado formateado)
    // ==========================================================

    /**
     * Devuelve 'Activo' o 'Inactivo' según el valor del campo 'activo'
     */
    public function getEstadoActivoAttribute()
    {
        return $this->activo == 1 ? 'Activo' : 'Inactivo';
    }

    /**
     * Devuelve la clase CSS del badge: bg-success (verde) si activo, bg-danger (rojo) si inactivo
     */
    public function getEstadoBadgeAttribute()
    {
        return $this->activo == 1 ? 'bg-success' : 'bg-danger';
    }
}