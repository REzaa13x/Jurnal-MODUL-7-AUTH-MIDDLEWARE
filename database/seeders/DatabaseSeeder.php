<?php

namespace Database\Seeders;

use App\Models\Buyer;
use App\Models\Seller;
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
        // Create a test admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        // Create sample buyers
        Buyer::factory()->create([
            'name' => 'John Buyer',
            'email' => 'john.buyer@example.com',
            'password' => bcrypt('password'),
        ]);

        Buyer::factory(2)->create(); // Additional buyers with faker data

        // Create sample sellers
        Seller::factory()->create([
            'name' => 'Jane Seller',
            'email' => 'jane.seller@example.com',
            'password' => bcrypt('password'),
        ]);

        Seller::factory(2)->create(); // Additional sellers with faker data
    }
}