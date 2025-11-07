<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\genero;

class GeneroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $femenino = new genero();
        $femenino -> genero = "Femenino";
        $femenino -> save();
        
        $masculino = new genero();
        $masculino -> genero = "Masculino";
        $masculino -> save();

    }
}
