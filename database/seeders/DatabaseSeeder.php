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
        //User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'yanaung85@gmail.com',
            'password' => 'Super@LVLadmin'
        ]);

        User::factory()->create([
            'name' => 'User',
            'email' => 'yanaung@gmail.com',
            'password' => 'Super@LVLadmin'
        ]);

        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RoleUserSeeder::class,
            PermissionRole::class,
            MessageSeeder::class
        ]);
    }
}
