<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parroquia extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'parroquias';

    // IMPORTANTE: La clave primaria es 'id' (así está en la base de datos)
    // No es necesario definir $primaryKey porque Laravel asume 'id' por defecto.
    // Si antes tenías 'id_parroquia', elimínalo.

    // Los timestamps están presentes (created_at, updated_at)
    public $timestamps = true;

    // Campos que se pueden asignar masivamente
    protected $fillable = ['nombre', 'id_municipio'];

    /**
     * Relación: una parroquia pertenece a un municipio
     * Clave foránea en parroquias: 'id_municipio'
     * Clave local en municipios: 'id_municipio' (si la tabla municipios usa 'id_municipio' como primaryKey)
     */
    public function municipio()
    {
        return $this->belongsTo(Municipio::class, 'id_municipio', 'id_municipio');
    }
}