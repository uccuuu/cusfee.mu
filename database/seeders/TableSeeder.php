<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        CafeTable::create(['type' => 'general', 'label' => 'Ambil di', 'name' => 'Bar']);

        foreach (range(1, 8) as $n) {
            CafeTable::create([
                'name' => str_pad((string) $n, 2, '0', STR_PAD_LEFT),
                'area' => $n <= 6 ? 'Indoor' : 'Outdoor',
                'capacity' => $n % 3 === 0 ? 4 : 2,
            ]);
        }

        foreach (['Bar 1', 'Bar 2', 'Sofa'] as $name) {
            CafeTable::create(['label' => 'Spot', 'name' => $name, 'area' => 'Indoor']);
        }
    }
}
