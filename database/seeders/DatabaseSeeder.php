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
        // Password bawaan hanya untuk lokal/showcase; di produksi wajib diisi lewat SEED_STAFF_PASSWORD.
        $password = env('SEED_STAFF_PASSWORD') ?: (app()->isProduction() ? null : 'password');
        if (! $password) {
            throw new \RuntimeException('Isi SEED_STAFF_PASSWORD di .env sebelum seeding di produksi.');
        }

        User::factory()->owner()->create([
            'name' => 'Owner cusfee.mu',
            'email' => 'owner@cusfee.test',
            'password' => $password,
        ]);

        User::factory()->create([
            'name' => 'Admin cusfee.mu',
            'email' => 'admin@cusfee.test',
            'password' => $password,
        ]);

        $this->call([MenuSeeder::class, TableSeeder::class, DemoOrderSeeder::class]);
    }
}
