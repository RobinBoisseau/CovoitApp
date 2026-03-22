<?php

namespace Database\Seeders;

use App\Models\Employe;
use App\Models\Voiture;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   public function run(): void
{
    // Crée 10 employés via le factory
    \App\Models\Employe::factory(10)->create()->each(function ($employe) {
        
        // Pour chaque employé, on crée entre 0 et 2 voitures
        $nbVoitures = rand(0, 2);
        
        if ($nbVoitures > 0) {
            \App\Models\Voiture::factory($nbVoitures)->create([
                'employe_id' => $employe->id,
            ]);
        }
    });
}
}