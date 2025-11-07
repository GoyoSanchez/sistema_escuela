<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_cedula',
        'user_name',
        'user_role',
        'route_path',
    ];

    public function usuario()
    {
        // El campo 'usuario_cedula' de esta tabla referencia a 'cedula' en la clase User
        return $this->belongsTo(User::class, 'usuario_cedula', 'cedula');
    }

    /**
     * Accesor para obtener la cédula del usuario relacionado.
     * @return string|null
     */
    public function getUserCedulaAttribute()
    {
        // Verificamos si la relación 'usuario' ya fue cargada para evitar consultas N+1
        // y si la relación existe, devolvemos el campo 'cedula'.
        return $this->usuario ? $this->usuario->cedula : null;
    }
}
