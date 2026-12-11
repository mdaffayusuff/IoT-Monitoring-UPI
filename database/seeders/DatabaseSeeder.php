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
            'password' => bcrypt('test123'), // Replace with a secure password
        ]);

        User::factory()->create([
            'name' => 'Staff_001',
            'email' => 'staf@upi.edu',
            'password' => bcrypt('staftesting_123'), // Replace with a secure password
        ]);
    }
}
