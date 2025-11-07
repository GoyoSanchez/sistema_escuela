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

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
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
    ];

    protected static function booted()
    {

        // Funcion que se genera al momento de crear un estudiante
        static::creating(function ($estudiante) {
            $estudiante->validarDatosGenerales();
            $estudiante->validarEstudianteCrear();
            $estudiante->formatearNombreCompleto();
        });

        // Funcion que se genera al momento de actualizar un estudiante
        static::updating(function ($estudiante) {
            $estudiante->validarDatosGenerales();
            $estudiante->validarEstudianteActualizar();
            $estudiante->formatearNombreCompleto();
        });
    }


    private function validarDatosGenerales () {
        
        // Esta regex permite cedula estudiantil y cédula normal
        $regex = "/^([1-9][0-9]{2}[1-9][0-9]{5,8}|[1-9][0-9]{7,8})$/";
        if (!preg_match($regex, $this->cedula)) {
            throw ValidationException::withMessages(["El formato de la cédula no es válido."]);
        }

        // Validar que los nombres y apellidos estén en un formato válido
        $regexNombreApellido = "/^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/"; // Se permiten letras, acentos y espacios
        if (!preg_match($regexNombreApellido, $this->nombres)) {
            throw ValidationException::withMessages(["El nombre no tiene un formato válido."]);
        }

        if (!preg_match($regexNombreApellido, $this->apellidos)) {
            throw ValidationException::withMessages(["El apellido no tiene un formato válido."]);
        }

        // Validar que el id_genero exista en la tabla generos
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


    function validarEstudianteCrear() {

        // Validar que no exista la cédula ingresada
        if (Estudiante::where("cedula", $this->cedula)->exists()) {
            $mensaje = "Ya existe un Estudiante con la cédula '{$this->cedula}'. Por favor, verifique los datos o utilice una cédula diferente.";
            throw ValidationException::withMessages([$mensaje]);
        }


        // Validar la fecha de nacimiento
        $fechaNacimiento = \DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento);
        if (!$fechaNacimiento) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }

        // Verificar que la edad esté entre 5 y 13 años. Se permiten con 13 años y 6 meses por ejemplo.
        $fechaActual = new \DateTime();
        $edad = $fechaActual->diff($fechaNacimiento)->y;

        if ($edad < 5 || $edad > 13) {
            throw ValidationException::withMessages(["La edad debe estar entre 5 y 13 años. Verifique la fecha de nacimiento ingresada."]);
        } 


        // Validar que la fecha_registro sea mayor a la del último estudiante creado. Con esto nos aseguramos que si la fecha se atrasa por cualquier motivo (como la batería de la bios) no se permitan hacer registros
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
    
    function validarEstudianteActualizar() {

       // Verificamos si la cédula ha cambiado
       $estudianteOriginal = Estudiante::find($this->id_estudiante);
        
       // Si se intenta actualizar la cédula, verificamos que se coloque una que no exista
       if ($this->cedula !== $estudianteOriginal->cedula) {
           if (Estudiante::where("cedula", $this->cedula)->exists()) {
               $mensaje = "Ya existe un Estudiante con la cédula '{$this->cedula}'. Por favor, verifique los datos o utilice una cédula diferente.";
               throw ValidationException::withMessages([$mensaje]);
           }
        }

        // Validar la fecha de nacimiento
        $fechaNacimiento = \DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento);
        if (!$fechaNacimiento) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }

    }

    public function formatearNombreCompleto () {
        // Convierte a minusculas los nombres y pone la primera letra en mayúscula

        $this->nombres = ucwords(mb_strtolower($this->nombres));
        $this->apellidos = ucwords(mb_strtolower($this->apellidos));
    }


    // Esto se llama accesor, permite crear el campo edad solamente cuando sea llamado de un Estudiante 
    public function getEdadAttribute() {
        return Carbon::parse($this->fecha_nacimiento)->age;
    }

    public function getGeneroAttribute() {
        return Genero::nombreGenero($this->id_genero);
    }

    public function getNacionalidadAttribute() {
        return Nacionalidad::nombreNacionalidad($this->id_nacionalidad);
    }

    public function getEstadoactivoAttribute() {
        if ($this->activo == 1) {
            return "Activo";
        } else {
            return "Inactivo";
        }
    }
}
