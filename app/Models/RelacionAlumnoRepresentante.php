<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use App\Models\Estudiante;
use App\Models\Representante;
use App\Models\Parentesco;

class RelacionAlumnoRepresentante extends Model
{
    use HasFactory;
    protected $table = "relacion_alumno_representante";
    
    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
    public $timestamps = false;

    protected $primaryKey = "cedula_estudiante";

    protected $fillable = [
        "cedula_estudiante",
        "cedula_representante",
        "id_parentesco"
    ];


    protected static function booted()
    {
        // Función que se genera al momento de crear un estudiante
        static::creating(function ($relacion) {
            $relacion -> validarRelacionCrear();
        });

        // Función que se genera al momento de actualizar un estudiante
        static::updating(function ($relacion) {
            $relacion -> validarRelacionActualizar();
        });
    }

    public function validarRelacionCrear() {

        if (!Estudiante::where("cedula", $this->cedula_estudiante) -> exists()) {
            throw ValidationException::withMessages(["No existe ningún estudiante con la cédula introducida"]);
        }
        
        if (!Representante::where("cedula", $this->cedula_representante) -> exists()) {
            throw ValidationException::withMessages(["No existe ningún representante con la cédula introducida"]);
        }
        
        if (!Parentesco::where("id_parentesco", $this->id_parentesco) -> exists()) {
            throw ValidationException::withMessages(["El parentesco seleccionado no existe"]);
        }

        if (RelacionAlumnoRepresentante::where("cedula_estudiante", $this -> cedula_estudiante)->exists()) {
            $mensaje = "El estudiante de cédula '$this->cedula_estudiante' ya tiene un representante asignado";
            throw ValidationException::withMessages([$mensaje]);
        }
    }

    public function validarRelacionActualizar() {

        if (!Estudiante::where("cedula", $this->cedula_estudiante) -> exists()) {
            throw ValidationException::withMessages(["No existe ningún estudiante con la cédula introducida"]);
        }
        
        if (!Representante::where("cedula", $this->cedula_representante) -> exists()) {
            throw ValidationException::withMessages(["No existe ningún representante con la cédula $this->cedula_representante"]);
        }
        
        if (!Parentesco::where("id_parentesco", $this->id_parentesco) -> exists()) {
            throw ValidationException::withMessages(["El parentesco seleccionado no existe"]);
        }
    }
}
