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

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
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

        // Funcion que se genera al momento de crear un representante
        static::creating(function ($representante) {
            $representante -> validarDatosGenerales();
            $representante -> validarRepresentanteCrear();
            $representante -> formatearNombreCompleto();
        });

        static::updating (function ($representante) {
            $representante -> validarDatosGenerales();
            $representante -> validarRepresentanteActualizar();
            $representante -> formatearNombreCompleto();
        });
    }


    private function validarDatosGenerales () {
        
        // Validar que el formato de la cédula este correcto
        $regex = "/^[1-9][0-9]{5,8}$/";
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

    }


    public function validarRepresentanteCrear() {

        // Validar que no exista la cédula ingresada
        if (Representante::where("cedula", $this->cedula) -> exists()) {
            $mensaje = "Ya existe un Representante con la cédula '{$this->cedula}'. Por favor, verifique los datos o utilice una cédula diferente.";
            throw ValidationException::withMessages([$mensaje]);
        }
        
        // Validar que el formato del número de teléfono esté correcto
        $regex = "/^[\d\-]+$/"; // se pueden ingresar números y guiones
        if (!preg_match($regex, $this->telefono)) {
            throw ValidationException::withMessages(["El formato del número de teléfono no es válido."]);
        }

        
        // Validar la fecha de nacimiento
        if (!\DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento)) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }


        // Validar que no exista el correo ingresado
        if (Representante::where("correo", $this->correo) -> exists()) {
            throw ValidationException::withMessages([
                "Ya existe un Representante con el mismo correo electrónico. Por favor cambielo y vuelva a intentarlo"
            ]);
        }

        // Validar que no exista el teléfono ingresado
        if (Representante::where("telefono", $this->telefono) -> exists()) {
            $mensaje = "Ya existe un Representante con el mismo número de teléfono. Por favor cambielo y vuelva a intentarlo";
            throw ValidationException::withMessages([$mensaje]);
        }


        // Validar que la fecha_registro sea mayor a la del último representante creado. Con esto nos aseguramos que si la fecha se atrasa por cualquier motivo (como la batería de la bios) no se permitan hacer registros
        $ultimoRepresentante = Representante::orderBy('fecha_registro', 'desc')->first();

        if ($ultimoRepresentante) {
            $fechaRegistroUltimo = Carbon::parse($ultimoRepresentante->fecha_registro);
            $fechaActualRegistro = Carbon::now();

            if ($fechaActualRegistro <= $fechaRegistroUltimo) {
                throw ValidationException::withMessages([
                    "Al parecer hay un problema con la fecha del servidor. Por favor asegurese de que tenga la hora configurada correctamente"
                ]);
            }
        }
        
    }

    function validarRepresentanteActualizar() {

        // Verificamos si la cédula ha cambiado
        $representanteOriginal = Representante::find($this->id_representante);
         
        if ($this->cedula !== $representanteOriginal->cedula) {
            // Solo valida si la cédula ha cambiado
            if (Representante::where("cedula", $this->cedula)->exists()) {
                $mensaje = "Ya existe un Representante con la cédula '{$this->cedula}'. Por favor, verifique los datos o utilice una cédula diferente.";
                throw ValidationException::withMessages([$mensaje]);
            }
        }
 
        // Validar la fecha de nacimiento
        $fechaNacimiento = \DateTime::createFromFormat("Y-m-d", $this->fecha_nacimiento);
        if (!$fechaNacimiento) {
            throw ValidationException::withMessages(["La fecha de nacimiento no es válida"]);
        }

        // Verificar si el correo ha cambiado
        if ($this->correo !== $representanteOriginal->correo) {
            // Validar que no exista otro representante con el mismo correo
            if (Representante::where("correo", $this->correo)->exists()) {
                throw ValidationException::withMessages([
                    "Ya existe un Representante con el mismo correo electrónico. Por favor cámbielo y vuelva a intentarlo."
                ]);
            }
        }

        // Verificar si el teléfono ha cambiado
        if ($this->telefono !== $representanteOriginal->telefono) {
            // Validar que no exista otro representante con el mismo número de teléfono
            if (Representante::where("telefono", $this->telefono)->exists()) {
                $mensaje = "Ya existe un Representante con el mismo número de teléfono. Por favor cámbielo y vuelva a intentarlo.";
                throw ValidationException::withMessages([$mensaje]);
            }
        }
 
    }

    public function formatearNombreCompleto () {
        // Convierte a minusculas los nombres y pone la primera letra en mayúscula

        $this->nombres = ucwords(strtolower($this->nombres));
        $this->apellidos = ucwords(strtolower($this->apellidos));
    }

    public function getEdadAttribute() {
        return Carbon::parse($this->fecha_nacimiento)->age;
    }

    public function getGeneroAttribute() {
        return Genero::nombreGenero($this->id_genero);
    }

    public function getNacionalidadAttribute() {
        return Nacionalidad::nombreNacionalidad($this->id_nacionalidad);
    }

}
