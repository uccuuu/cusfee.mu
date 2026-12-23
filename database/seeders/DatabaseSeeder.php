<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Akun contoh untuk pengembangan lokal. Password: "password".
     * Data menu, meja, dan pesanan contoh menyusul bersama migrasi fase 1.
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
    }
}
