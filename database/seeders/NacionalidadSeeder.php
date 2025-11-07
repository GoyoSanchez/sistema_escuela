<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Nacionalidad;

class NacionalidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venezolano = new Nacionalidad();
        $venezolano -> nacionalidad = "Venezolano";
        $venezolano -> save();
        
        $extranjero = new Nacionalidad();
        $extranjero -> nacionalidad = "Extranjero";
        $extranjero -> save();
    }
}
