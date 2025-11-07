<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Parentesco;
use App\Models\RelacionAlumnoRepresentante;

class ParentescoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parentesco1 = new Parentesco();
        $parentesco1->parentesco="Mamá";
        $parentesco1->save();
        $parentesco2 = new Parentesco();
        $parentesco2->parentesco="Papá";
        $parentesco2->save();
        $parentesco3 = new Parentesco();
        $parentesco3->parentesco="Abuela";
        $parentesco3->save();
        $parentesco4 = new Parentesco();
        $parentesco4->parentesco="Abuelo";
        $parentesco4->save();
        $parentesco5 = new Parentesco();
        $parentesco5->parentesco="Tía";
        $parentesco5->save();
        $parentesco6 = new Parentesco();
        $parentesco6->parentesco="Tío";
        $parentesco6->save();
        $parentesco7 = new Parentesco();
        $parentesco7->parentesco="Hermana";
        $parentesco7->save();
        $parentesco8 = new Parentesco();
        $parentesco8->parentesco="Hermano";
        $parentesco8->save();
        $parentesco9 = new Parentesco();
        $parentesco9->parentesco="Bisabuela";
        $parentesco9->save();
        $parentesco10 = new Parentesco();
        $parentesco10->parentesco="Bisabuelo";
        $parentesco10->save();
        $parentesco11 = new Parentesco();
        $parentesco11->parentesco="Otro";
        $parentesco11->save();

    }
}
