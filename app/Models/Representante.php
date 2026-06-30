<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;
use App\Models\Genero;
use App\Models\Nacionalidad;

class Representante extends Model
{
    use HasFactory;
    protected $table = "representantes";
    public $timestamps = false;
    protected $primaryKey = 'id_representante';
    protected $fillable = [
        'nombres',
        'apellidos',
        'cedula',
        'id_genero',
        'fecha_nacimiento',
        'lugar_nacimiento',
        'id_nacionalidad',
        'correo',
        'telefono',
    ];

    protected static function booted()
    {
        static::creating(function ($representante) {
            // ==================================================
            // Si no se ha asignado nacionalidad, se deduce del tipo de cédula
            // ==================================================
            if (empty($representante->id_nacionalidad)) {
                $tipo = substr($representante->cedula, 0, 1);
                $representante->id_nacionalidad = ($tipo == 'V') ? 1 : 2;
            }
            $representante->validarDatosGenerales();
            $representante->validarRepresentanteCrear();
            $representante->formatearNombreCompleto();
        });

        static::updating(function ($representante) {
            $representante->validarDatosGenerales();
            $representante->validarRepresentanteActualizar();
            $representante->formatearNombreCompleto();
        });
    }

    private function validarDatosGenerales()
    {
        // No validar formato de cédula (ya se valida en controlador)
        $regexNombreApellido = "/^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/";
        if (!preg_match($regexNombreApellido, $this->nombres)) {
            throw ValidationException::withMessages(["El nombre no tiene un formato válido."]);
        }
        if (!preg_match($regexNombreApellido, $this->apellidos)) {
            throw ValidationException::withMessages(["El apellido no tiene un formato válido."]);
        }

        if (!in_array($this->id_genero, Genero::pluck("id_genero")->toArray())) {
            throw ValidationException::withMessages(["El género seleccionado no existe"]);
        }
        if (!in_array($this->id_nacionalidad, Nacionalidad::pluck("id_nacionalidad")->toArray())) {
            throw ValidationException::withMessages(["La nacionalidad seleccionada no existe"]);
        }

        if (!\DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento)) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }
    }

    public function validarRepresentanteCrear()
    {
        $regexTelefono = "/^[\d\-]+$/";
        if (!preg_match($regexTelefono, $this->telefono)) {
            throw ValidationException::withMessages(["El formato del número de teléfono no es válido."]);
        }

        if (Representante::where("correo", $this->correo)->exists()) {
            throw ValidationException::withMessages([
                "Ya existe un Representante con el mismo correo electrónico."
            ]);
        }

        if (Representante::where("telefono", $this->telefono)->exists()) {
            throw ValidationException::withMessages([
                "Ya existe un Representante con el mismo número de teléfono."
            ]);
        }
    }

    function validarRepresentanteActualizar()
    {
        // Validaciones específicas de actualización (omitimos unicidad de cédula porque ya se hace en controlador)
        if (!\DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento)) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }
    }

    public function formatearNombreCompleto()
    {
        $this->nombres = ucwords(strtolower($this->nombres));
        $this->apellidos = ucwords(strtolower($this->apellidos));
    }

    public function getEdadAttribute()
    {
        return Carbon::parse($this->fecha_nacimiento)->age;
    }

    public function getGeneroAttribute()
    {
        return Genero::nombreGenero($this->id_genero);
    }

    public function getNacionalidadAttribute()
    {
        return Nacionalidad::nombreNacionalidad($this->id_nacionalidad);
    }
}