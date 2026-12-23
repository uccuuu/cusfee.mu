<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     *
     * Data contoh untuk lokal dan mode showcase. Password akun: "password".
     */
    public function run(): void
    {
        User::factory()->owner()->create([
            'name' => 'Owner cusfee.mu',
            'email' => 'owner@cusfee.test',
        ]);

        User::factory()->create([
            'name' => 'Admin cusfee.mu',
            'email' => 'admin@cusfee.test',
        ]);

        $this->call([MenuSeeder::class, TableSeeder::class, DemoOrderSeeder::class]);
    }
}
