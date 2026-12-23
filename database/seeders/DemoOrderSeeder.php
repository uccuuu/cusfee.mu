<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\CafeTable;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

/** Riwayat pesanan 4 minggu terakhir supaya dashboard owner langsung hidup. */
class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);
        $products = Product::with('optionGroups.options')->get();
        $tables = CafeTable::where('type', 'table')->get();
        // Bobot per jam: ramai jam 10, 16, dan 19.
        $hours = [8 => 2, 9 => 3, 10 => 6, 11 => 4, 12 => 5, 13 => 4, 14 => 3, 15 => 5, 16 => 8, 17 => 6, 18 => 5, 19 => 9, 20 => 7, 21 => 3];
        $pool = collect($hours)->flatMap(fn ($w, $h) => array_fill(0, $w, $h))->all();

        foreach (range(28, 0) as $daysAgo) {
            $count = mt_rand(18, 34) + (now()->subDays($daysAgo)->isWeekend() ? 12 : 0);

            for ($n = 1; $n <= $count; $n++) {
                $at = now()->subDays($daysAgo)->setTime($pool[array_rand($pool)], mt_rand(0, 59));
                if ($at->isFuture()) {
                    continue;
                }

                $source = mt_rand(1, 10) <= 3 ? 'cashier' : 'qr';
                $order = Order::create([
                    'code' => 'CF-'.$at->format('ymd').'-'.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                    'cafe_table_id' => $source === 'qr' ? $tables->random()->id : null,
                    'source' => $source,
                    'serving_method' => $source === 'qr' ? 'delivered' : 'pickup',
                    'status' => OrderStatus::Completed,
                    'payment_method' => mt_rand(0, 1) ? 'online' : 'cashier',
                    'subtotal' => 0,
                    'total' => 0,
                    'paid_at' => $at,
                    'is_simulated' => true,
                    'created_at' => $at,
                    'updated_at' => $at,
                ]);

                $subtotal = 0;
                foreach ($products->random(mt_rand(1, 3)) as $product) {
                    $qty = mt_rand(1, 10) <= 8 ? 1 : 2;
                    $chosen = $product->optionGroups->map(fn ($g) => $g->options->random());
                    $unit = $product->price + $chosen->sum('extra_price');
                    $item = $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $unit,
                        'quantity' => $qty,
                        'subtotal' => $unit * $qty,
                        'created_at' => $at,
                        'updated_at' => $at,
                    ]);
                    $item->options()->createMany($chosen->map(fn ($o) => ['option_name' => $o->name, 'extra_price' => $o->extra_price])->all());
                    $subtotal += $unit * $qty;
                }

                $tax = intdiv($subtotal * 10, 100);
                $order->update(['subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax]);
            }
        }
    }
}
