<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\Role;


class User extends Authenticatable
{
    use HasFactory;

    // La tabla asociada al modelo.
    protected $table = 'usuarios';

    // La clave primaria es 'cedula'
    protected $primaryKey = 'cedula';

    // Los atributos que son asignables en masa.
    protected $fillable = [
        'name',
        'cedula',
        'password',
        'id_rol',
        'ha_configurado_contraseña',
        'activo',
    ];

    // Los atributos que deberían estar ocultos para los arrays.
    protected $hidden = [
        'password', // El campo 'password' no se debe mostrar en las respuestas JSON
    ];

    /**
     * MUTATOR: Encripta la contraseña CADA VEZ que se asigna un valor a $user->password.
     * Esto centraliza el hashing para CREACIÓN y ACTUALIZACIÓN (incluyendo reinicio).
     **/
    protected function setPasswordAttribute(string $value): void
    {
        // Importante: Solo hashear si el valor no está vacío.
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    protected static function booted()
    {
        // Hook que se ejecuta ANTES de guardar el modelo (CREATE y UPDATE)
        static::saving(function ($user) {
            // Aplicar validaciones en cada guardado
            $user->validarNombre();
            $user->validarRol();
        });

        // Hook que se ejecutar solo al crear un modelo
        static::creating(function ($user) {

            $user->validarNombre();
            $user->validarContraseña();
            $user->validarCedula();
            $user->validarRol();
        });
    }

    // Validar la contraseña antes de guardarla.
    private function validarContraseña()
    {
        // Comprobar que la contraseña tiene al menos 3 caracteres
        if (strlen($this->password) < 8) {
            $mensaje = "La contraseña debe tener al menos 8 caracteres.";
            throw ValidationException::withMessages(['password' => $mensaje]);
        }
    }

    // Validar el nombre antes de guardarlo.
    private function validarNombre()
    {
        // Comprobar que el nombre no contenga números o caracteres no válidos
        $regexNombreApellido = "/^[A-Za-zÁáÉéÍíÓóÚúÑñ ]+$/"; // Se permiten letras, acentos y espacios
        if (!preg_match($regexNombreApellido, $this->name)) {
            throw ValidationException::withMessages(["El nombre no tiene un formato válido."]);
        }
    }

    private function validarRol () {
        $rolValido = Role::where('id_rol', $this->id_rol)->exists();
        if (!$rolValido) {
            $mensaje = "El rol seleccionado no es válido";
            throw ValidationException::withMessages([$mensaje]);
        }
    }

    private function validarCedula () {

        // Validar que el formato de la cédula este correcto
        $regex = "/^[1-9][0-9]{5,8}$/";
        if (!preg_match($regex, $this->cedula)) {
            throw ValidationException::withMessages(["El formato de la cédula no es válido."]);
        }

        // Luego validamos que no exista en la base de datos
        $cedulaExiste = User::where('cedula', $this->cedula)->exists();
        if ($cedulaExiste) {
            $mensaje = "Ya existe un usuario con la cédula ingresada";
            throw ValidationException::withMessages([$mensaje]);
        }
    }

    /**
     * Relación con la tabla de Role.
     * Un usuario puede tener un solo rol.
     */
    public function rol()
    {
        return $this->belongsTo(Role::class, 'id_rol'); 
    }

}
