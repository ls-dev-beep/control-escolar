<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@control-escolar.test'],
            [
                'name' => 'Mariana Soto',
                'password' => bcrypt('Password123!'),
                'rol' => 'admin',
                'activo' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
