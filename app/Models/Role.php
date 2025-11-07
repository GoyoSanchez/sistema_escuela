<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // La tabla asociada al modelo
    protected $table = 'roles';

    // La clave primaria de la tabla
    protected $primaryKey = 'id_rol';

    // Eliminamos los timestamps
    public $timestamps = false;

    // Los atributos que son asignables en masa
    protected $fillable = [
        'nombre',
    ];

    /**
     * Relación con la tabla de usuarios.
     * Un rol puede tener muchos usuarios.
     */
    public function usuarios()
    {
        return $this->hasMany(User::class, 'id_rol');
    }
}
