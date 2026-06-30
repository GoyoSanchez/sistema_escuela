<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;
use App\Models\Genero;
use App\Models\Nacionalidad;

class Estudiante extends Model
{
    use HasFactory;
    protected $table = "estudiantes";

    public $timestamps = false;

    protected $primaryKey = 'id_estudiante';
    protected $fillable = [
        'nombres',
        'apellidos',
        'cedula',
        'id_genero',
        'fecha_nacimiento',
        'lugar_nacimiento',
        'id_nacionalidad',
        'activo',
        'foto',
    ];

    protected static function booted()
    {
        static::creating(function ($estudiante) {
            $estudiante->validarDatosGenerales();
            $estudiante->validarEstudianteCrear();
            $estudiante->formatearNombreCompleto();
        });

        static::updating(function ($estudiante) {
            $estudiante->validarDatosGenerales();
            $estudiante->validarEstudianteActualizar();
            $estudiante->formatearNombreCompleto();
        });
    }

    private function validarDatosGenerales()
    {
        // Nueva expresión regular: letra V o E, guión, y 7 u 8 dígitos numéricos
        $regexCedula = "/^[VE]-[0-9]{7,8}$/";
        if (!preg_match($regexCedula, $this->cedula)) {
            throw ValidationException::withMessages(["El formato de la cédula no es válido. Use V-12345678 o E-1234567 (7-8 dígitos)."]);
        }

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
        if (!in_array($this->activo, [0, 1])) {
            throw ValidationException::withMessages(["Ha ocurrido un error con el estado del estudiante"]);
        }
    }

    function validarEstudianteCrear()
    {
        if (Estudiante::where("cedula", $this->cedula)->exists()) {
            $mensaje = "Ya existe un Estudiante con la cédula '{$this->cedula}'. Por favor, verifique los datos o utilice una cédula diferente.";
            throw ValidationException::withMessages([$mensaje]);
        }

        $fechaNacimiento = \DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento);
        if (!$fechaNacimiento) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }

        $fechaActual = new \DateTime();
        $edad = $fechaActual->diff($fechaNacimiento)->y;
        if ($edad < 5 || $edad > 13) {
            throw ValidationException::withMessages(["La edad debe estar entre 5 y 13 años. Verifique la fecha de nacimiento ingresada."]);
        }

        $ultimoEstudiante = Estudiante::orderBy('fecha_registro', 'desc')->first();
        if ($ultimoEstudiante) {
            $fechaRegistroUltimo = Carbon::parse($ultimoEstudiante->fecha_registro);
            $fechaActualRegistro = Carbon::now();
            if ($fechaActualRegistro <= $fechaRegistroUltimo) {
                throw ValidationException::withMessages([
                    "Al parecer hay un problema con la fecha del servidor. Por favor asegurese de que tenga la hora configurada correctamente"
                ]);
            }
        }
    }

    function validarEstudianteActualizar()
    {
        $estudianteOriginal = Estudiante::find($this->id_estudiante);
        if ($this->cedula !== $estudianteOriginal->cedula) {
            if (Estudiante::where("cedula", $this->cedula)->exists()) {
                $mensaje = "Ya existe un Estudiante con la cédula '{$this->cedula}'. Por favor, verifique los datos o utilice una cédula diferente.";
                throw ValidationException::withMessages([$mensaje]);
            }
        }

        $fechaNacimiento = \DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento);
        if (!$fechaNacimiento) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }
    }

    public function formatearNombreCompleto()
    {
        $this->nombres = ucwords(mb_strtolower($this->nombres));
        $this->apellidos = ucwords(mb_strtolower($this->apellidos));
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

    public function getEstadoactivoAttribute()
    {
        return $this->activo == 1 ? "Activo" : "Inactivo";
    }

    public function carnets()
    {
        return $this->hasMany(Carnet::class, 'cedula', 'cedula');
    }
}