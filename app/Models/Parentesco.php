<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parentesco extends Model
{
    use HasFactory;
    protected $table = "parentescos";

    // Con esto se evita el crear los campos por defecto de laravel de update_at y created_at
    public $timestamps = false;
}
