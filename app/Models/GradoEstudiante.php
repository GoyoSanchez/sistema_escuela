<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class GradoEstudiante extends Model
{
    use HasFactory;
    protected $table = "grado_estudiante";

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
    public $timestamps = false;
    
    protected $primaryKey = 'cedula'; // Decimos que cedula es la clave primaria
    public $incrementing = false; // decimos que no sera un entero autoincremental

    protected $fillable = [
        'cedula',
        'grado',
        'seccion',
        'escolaridad'
    ];


    protected static function booted () {
        static::creating(function ($estudiante) {
            $estudiante -> validarEstudiante();
            $estudiante -> validacionesGrados();
        });

        static::updating(function ($estudiante) {
            $estudiante -> validacionesGrados();
        });
    }

    private function validarEstudiante () {
        if (GradoEstudiante::where("cedula", $this->cedula)->exists()) {
            $mensaje = "El estudiante con la cedula '{$this->cedula}' ya tiene un grado asignado, por lo que no se puede asignar a otro.";
            throw ValidationException::withMessages([$mensaje]);
        }
    }

    private function validacionesGrados() {
        $gradosDisponibles = self::obtenerGrados();
        $seccionesDisponibles = self::obtenerSecciones();

        if (!in_array($this->grado, $gradosDisponibles)) {
            $mensaje = "El grado seleccionado no es válido";
            throw ValidationException::withMessages([$mensaje]);
        }
        if (!in_array($this->seccion, $seccionesDisponibles)) {
            $mensaje = "La sección seleccionada no es válida";
            throw ValidationException::withMessages([$mensaje]);
        }

    }


    public static function obtenerGrados() {
        $grados = ["1", "2", "3", "4", "5", "6"];
        return $grados;
    }

    public static function obtenerSecciones() {
        $secciones = ["A", "B"];
        return $secciones;
    }

}
