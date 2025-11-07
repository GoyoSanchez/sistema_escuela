<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nacionalidad extends Model
{
    use HasFactory;

    protected $table = "nacionalidades";

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
    public $timestamps = false;

    public static function nombreNacionalidad($id_nacionalidad) {
        $nacionalidad = self::where('id_nacionalidad', $id_nacionalidad)
            ->select('nacionalidad')
            ->first();
        
        return $nacionalidad ? $nacionalidad->nacionalidad : null;
    }
}
