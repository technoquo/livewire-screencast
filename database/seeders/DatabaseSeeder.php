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
        ]);

        // Uncomment the line below to seed posts
         \App\Models\Post::factory(10)->create();

        // Uncomment the line below to seed users
        // \App\Models\User::factory(10)->create();

        // Uncomment the line below to seed todos
        // \App\Models\Todo::factory(10)->create();

        // Uncomment the line below to seed comments
        // \App\Models\Comment::factory(10)->create();
    }
}
