<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreguntaSeguridad extends Model
{
    use HasFactory;

    // La tabla asociada al modelo
    protected $table = 'preguntas_seguridad';

    protected $fillable = [
        'question',
    ];

    // Deshabilitar created at y updated at
    public $timestamps = false;
}