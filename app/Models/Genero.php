<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genero extends Model
{
    use HasFactory;

    protected $table = "generos";

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
    public $timestamps = false;

    public static function nombreGenero($id_genero) {
        $genero = self::where('id_genero', $id_genero)
            ->select('genero')
            ->first();
        
        return $genero ? $genero->genero : null;
    }
}
