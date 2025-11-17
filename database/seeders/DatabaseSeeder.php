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

        User::create([
            'nama' => 'Jojo',
            'pasword' => bcrypt ('1122'),
            'role' => 'admin'
        ]);

        User::create([
            'nama' => 'Tiraww',
            'pasword' => bcrypt ('1212'),
            'role' => 'member'
        ]);
    }
}
