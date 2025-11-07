<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use App\Models\GradoEstudiante;


class HistorialGradoEstudiante extends Model
{
    use HasFactory;
    protected $table = "historial_grados_estudiantes";

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
    public $timestamps = false;

    protected $fillable = [
        'cedula',
        'año_inicio',
        'año_fin',
        'grado',
        'seccion'
    ];

    protected static function booted () {
        static::creating(function ($historialGE) {
            // Validar los datos básicos
            if (!$historialGE->validarDatosBasicos()) {
                return false;
            }

            // Verificar si existe un registro para el mismo año y actualizar si es necesario
            if ($historialGE->manejarRegistroExistente()) {
                return false;
            }
        });
    }

    private function validarDatosBasicos() {
        // Validar que el grado exista
        if (!in_array($this->grado, GradoEstudiante::obtenerGrados())) {
            throw ValidationException::withMessages(["El grado seleccionado no existe."]);
        }

        // Validar que la sección exista
        if (!in_array($this->seccion, GradoEstudiante::obtenerSecciones())) {
            throw ValidationException::withMessages(["La sección seleccionada no existe"]);
        }

        // Validar que el año_inicio sea menor que el año_fin
        if ($this->año_inicio >= $this->año_fin) {
            throw ValidationException::withMessages(["El año de inicio debe ser menor que el año de fin."]);
        }

        return true;
    }

    private function manejarRegistroExistente() {
        // Buscar si existe un registro para el mismo estudiante en el mismo año
        $registroExistente = self::where('cedula', $this->cedula)
            ->where('año_inicio', $this->año_inicio)
            ->where('año_fin', $this->año_fin)
            ->first();

        if ($registroExistente) {
            // Si es el mismo grado, actualizar la sección
            if ($registroExistente->grado === $this->grado) {
                $registroExistente->seccion = $this->seccion;
                $registroExistente->save();
                return true; // Evitar crear un nuevo registro
            }
            
            // Si es un grado diferente, permitir el nuevo registro (caso de ascenso)
            return false;
        }

        return false; // No existe registro, permitir la creación
    }
}
