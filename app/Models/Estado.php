<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    use HasFactory;

    // Nombre de la tabla en la base de datos
    protected $table = 'estados';

    // Clave primaria personalizada
    protected $primaryKey = 'id_estado';

    // La tabla tiene timestamps (created_at, updated_at)
    public $timestamps = true;

    // Campos que se pueden asignar masivamente
    protected $fillable = ['nombre', 'iso_code'];
}