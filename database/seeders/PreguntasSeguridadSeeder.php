<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreguntasSeguridadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Insertar preguntas de seguridad en la base de datos
        DB::table('preguntas_seguridad')->insert([
            ['question' => '¿Cuál es el nombre de tu primera mascota?'],
            ['question' => '¿En qué ciudad naciste?'],
            ['question' => '¿Cuál es el nombre de tu madre?'],
            ['question' => '¿Cuál es tu color favorito?'],
            ['question' => '¿En qué escuela primaria estudiaste?'],
            ['question' => '¿Cuál es tu comida favorita?'],
            ['question' => '¿Cuál es el nombre de tu mejor amigo/a de la infancia?'],
            ['question' => '¿En qué calle creciste?'],
            ['question' => '¿Cuál es el nombre de tu película favorita?'],
            ['question' => '¿Cuál es el nombre de tu lugar de vacaciones favorito?'],
            ['question' => '¿Cómo se llama tu primer profesor/a?'],
            ['question' => '¿Qué deporte te gusta más?'],
            ['question' => '¿En qué año naciste?'],
            ['question' => '¿Cuál es tu número de la suerte?'],
            ['question' => '¿En qué lugar se conocieron tus padres?'],
        ]);
    }
}
