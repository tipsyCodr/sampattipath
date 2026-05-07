<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'test@0987',
        ]);
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@shreeassociate.com',
            'password' => 'admin@0987',
        ]);

        $this->call([
            SolutionPlanSeeder::class,
            KeypointSeeder::class,
        ]);
    }
}
