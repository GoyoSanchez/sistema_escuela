<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    use HasFactory;

    protected $table = 'municipios';
    protected $primaryKey = 'id_municipio';
    public $timestamps = true;
    protected $fillable = ['nombre', 'id_estado'];

    // Relación: un municipio pertenece a un estado
    public function estado()
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

    // Relación: un municipio tiene muchas parroquias
    public function parroquias()
    {
        return $this->hasMany(Parroquia::class, 'id_municipio', 'id_municipio');
    }
}