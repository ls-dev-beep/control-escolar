<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);
        $this->call(GradosSeeder::class);
        $this->call(CiclosEscolaresSeeder::class);
        $this->call(DocentesSeeder::class);
        $this->call(GruposSeeder::class);
    }
}
