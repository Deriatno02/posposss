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

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name'     => 'admin',
            'email'    => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
            'role'     => 'admin',
        ]);
        
        User::create([
            'name'     => 'kasir',
            'email'    => 'kasir@gmail.com',
            'password' => bcrypt('kasir123'),
            'role'     => 'kasir',
        ]);

        $this->call(CustomerSeeder::class);
    }
}
