<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    

    public function run(): void
    {
        $this->call([
            PertanyaanAssessmentSeeder::class,
            PertanyaanScreeningSeeder::class,
            MasterContentSeeder::class,
            MateriContentSeeder::class,
            AsqSeContentSeeder::class,
        ]);
    }
}
