<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Materials extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = DB::table('projects')->get();

        foreach ($projects as $project) {
            // Determine a random number of materials to insert for each project
            $materialCount = rand(2, 4); // Randomize between 2 and 4 materials

            for ($i = 0; $i < $materialCount; $i++) {
                DB::table('materials')->insert([
                    'name' => 'Material ' . ($i + 1), // Unique name for each material
                    'ignition' => rand(0, 5),
                    'oxygen' => rand(0, 5),
                    'combustible' => rand(0, 5),
                    'confinement' => rand(0, 5),
                    'dispersion' => rand(0, 5),
                    'ignition_descr' => 'Ignition potential within the range.',
                    'oxygen_descr' => 'Oxygen level description.',
                    'combustible_descr' => 'Combustible material description.',
                    'confinement_descr' => 'Confinement risk description.',
                    'dispersion_descr' => 'Dispersion capability description.',
                    'projects_id' => $project->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
