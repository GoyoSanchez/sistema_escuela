<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Talla extends Model
{
    use HasFactory;
    protected $table = "tallas";

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
    public $timestamps = false;

    protected $primaryKey = 'cedula'; // Decimos que cedula es la clave primaria
    public $incrementing = false; // decimos que no sera un entero autoincremental

    protected $fillable = [
        'cedula',
        'camisa',
        'pantalon',
        'zapatos',
    ];

    protected static function booted() {

        static::creating(function ($talla) {
            $talla->validarTallas();
        });

        static::updating(function ($talla) {
            $talla->validarTallas();
        });

    }


    private function validarTallas() {

        // Esta regex solo permite o letras o números con un máximo de 20 caracteres
        $regex = "/^[A-Za-z]{1,20}$|^\d{1,20}$/";

        if (!preg_match($regex, $this->camisa)) {
            throw ValidationException::withMessages(["La camisa no tiene un formato Válido"]);
        }
        if (!preg_match($regex, $this->zapatos)) {
            throw ValidationException::withMessages(["Los zapatos no tiene un formato Válido"]);
        }
        if (!preg_match($regex, $this->pantalon)) {
            throw ValidationException::withMessages(["El pantalón no tiene un formato Válido"]);
        }

    }

}
