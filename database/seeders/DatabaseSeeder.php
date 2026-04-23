<?php

namespace Database\Seeders;

use App\Models\Menu;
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
        User::factory()->create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
        ]);

        Menu::insert([
            ['name' => 'Jasmine Rice', 'category' => 'Premium', 'price_per_kilo' => 90.00, 'stock' => 120, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dinorado Rice', 'category' => 'Special', 'price_per_kilo' => 85.00, 'stock' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sinandomeng Rice', 'category' => 'Classic', 'price_per_kilo' => 75.00, 'stock' => 140, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Brown Rice', 'category' => 'Healthy', 'price_per_kilo' => 95.00, 'stock' => 80, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
