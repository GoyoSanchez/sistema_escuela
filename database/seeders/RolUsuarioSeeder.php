<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class RolUsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rol1 = new Role;
        $rol1->nombre = 'Administrador';
        $rol1->save();

        $rol2 = new Role;
        $rol2->nombre = 'Secretario';
        $rol2->save();

        // Usuario administrador
        $usuario1 = new User;
        $usuario1->name = 'Administrador';
        $usuario1->cedula = '12345678';
        $usuario1->password = '1234';
        $usuario1->id_rol = '1';
        $usuario1->activo = true;
        $usuario1->save();

    }
}
