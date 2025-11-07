<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Representante;

class RepresentanteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $representante1 = new Representante;
        $representante1->cedula = '8025097';
        $representante1->nombres = "Omaira";
        $representante1->apellidos = "Albornoz Hernandez";
        $representante1->id_genero = "1";
        $representante1->fecha_nacimiento = "1962-11-25";
        $representante1->id_nacionalidad = "1";
        $representante1->lugar_nacimiento = "Ejido merida venezuela";
        $representante1->correo = "albornoz@gm.co";
        $representante1->telefono = "0414-0910161";
        $representante1->save();

        $representante2 = new Representante;
        $representante2->cedula = '4331855';
        $representante2->nombres = "Douglas Enrique";
        $representante2->apellidos = "Paz Suarez";
        $representante2->id_genero = "2";
        $representante2->fecha_nacimiento = "1956-10-10";
        $representante2->id_nacionalidad = "1";
        $representante2->lugar_nacimiento = "Maracaibo";
        $representante2->correo = "erik@gm.co";
        $representante2->telefono = "0412-33310161";
        $representante2->save();
    }
}
