<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\OptionGroup;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $size = $this->group('Ukuran', 'single', true, 1, ['Regular' => 0, 'Large' => 5000]);
        $temp = $this->group('Suhu', 'single', true, 2, ['Ice' => 0, 'Hot' => 0]);
        $sugar = $this->group('Gula', 'single', true, 3, ['Normal' => 0, 'Less sugar' => 0, 'Tanpa gula' => 0]);
        $extra = $this->group('Tambahan', 'multiple', false, 4, ['Extra shot' => 5000, 'Oat milk' => 6000, 'Sirup karamel' => 4000]);
        $spicy = $this->group('Level pedas', 'single', true, 5, ['Tidak pedas' => 0, 'Sedang' => 0, 'Pedas' => 0]);
        $egg = $this->group('Telur', 'multiple', false, 6, ['Tambah telur' => 5000]);

        $coffee = [$size, $temp, $sugar, $extra];

        $menu = [
            ['Kopi', 'drink', [
                ['iced kopi susu', 'Espresso double, gula aren, dan susu segar.', 25000, $coffee, 'wajib coba!'],
                ['americano', 'Espresso dan air, pahit yang jujur.', 20000, [$size, $temp, $extra], 'pahitnya pas!'],
                ['cafe latte', 'Espresso dengan susu steamed yang lembut.', 28000, $coffee, null],
                ['cappuccino', 'Espresso, susu, dan busa tebal.', 28000, [$size, $temp, $sugar, $extra], null],
                ['kopi susu pandan', 'Kopi susu dengan sirup pandan wangi.', 27000, $coffee, null],
            ]],
            ['Non-kopi', 'drink', [
                ['matcha latte', 'Matcha Jepang dan susu segar.', 28000, [$size, $temp, $sugar], null],
                ['chocolate', 'Cokelat pekat, tidak terlalu manis.', 25000, [$size, $temp, $sugar], null],
                ['lemon tea', 'Teh melati dengan perasan lemon segar.', 18000, [$size, $temp, $sugar], null],
            ]],
            ['Makanan', 'food', [
                ['nasi goreng kampung', 'Nasi goreng bumbu rumahan dengan kerupuk.', 32000, [$spicy, $egg], 'porsi kenyang'],
                ['mie goreng jawa', 'Mie goreng manis gurih dengan sayur.', 30000, [$spicy, $egg], null],
                ['rice bowl ayam sambal matah', 'Ayam crispy, nasi, dan sambal matah.', 35000, [$spicy], null],
            ]],
            ['Snack', 'food', [
                ['croissant butter', 'Croissant renyah, dipanggang tiap pagi.', 22000, [], null],
                ['pisang goreng keju', 'Pisang goreng, keju, dan susu kental manis.', 20000, [], null],
                ['french fries', 'Kentang goreng dengan saus sambal.', 22000, [], null],
            ]],
        ];

        foreach ($menu as $i => [$name, $photoType, $products]) {
            $category = Category::create([
                'name' => $name, 'slug' => Str::slug($name), 'photo_type' => $photoType, 'sort_order' => $i + 1,
            ]);

            foreach ($products as $j => [$pName, $desc, $price, $groups, $note]) {
                $product = $category->products()->create([
                    'name' => $pName,
                    'slug' => Str::slug($pName),
                    'description' => $desc,
                    'price' => $price,
                    'barista_note' => $note,
                    'sort_order' => $j + 1,
                ]);
                $product->optionGroups()->attach(collect($groups)->pluck('id'));
            }
        }

        // Menu lama dibuat 2 bulan lalu; hanya satu yang tampil berlabel "baru".
        Product::where('slug', '!=', 'kopi-susu-pandan')->update(['created_at' => now()->subMonths(2)]);
    }

    private function group(string $name, string $type, bool $required, int $order, array $options): OptionGroup
    {
        $group = OptionGroup::create(['name' => $name, 'type' => $type, 'is_required' => $required, 'sort_order' => $order]);

        $i = 0;
        foreach ($options as $optName => $price) {
            $group->options()->create(['name' => $optName, 'extra_price' => $price, 'sort_order' => ++$i]);
        }

        return $group;
    }
}
