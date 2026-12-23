<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Models\CafeTable;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Membuat pesanan dari QR maupun kasir. Harga selalu dihitung ulang di server.
 *
 * @param  array<int, array{product_id:int, quantity:int, option_ids?:array<int,int>, notes?:?string}>  $items
 */
class PlaceOrder
{
    public function __invoke(array $items, ?CafeTable $table, string $source, array $attrs = []): Order
    {
        $lines = $this->lines($items);
        $subtotal = $lines->sum(fn ($l) => $l['unit'] * $l['qty']);
        $tax = intdiv($subtotal * (int) Setting::get('tax_percent'), 100);
        $service = intdiv($subtotal * (int) Setting::get('service_percent'), 100);
        $pickup = $source === 'cashier' || $table?->isGeneral();

        return DB::transaction(function () use ($lines, $subtotal, $tax, $service, $table, $source, $pickup, $attrs) {
            $order = Order::create(array_merge([
                'code' => 'CF-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'cafe_table_id' => $table?->id,
                'source' => $source,
                'serving_method' => $pickup ? 'pickup' : 'delivered',
                // shortcut: nomor antrean dari jumlah pesanan pickup hari ini; bisa dobel bila dua pesanan masuk bersamaan, pakai counter atomik kalau ramai.
                'queue_number' => $pickup
                    ? 'A-'.str_pad((string) (Order::whereDate('created_at', today())->where('serving_method', 'pickup')->count() + 1), 3, '0', STR_PAD_LEFT)
                    : null,
                'status' => OrderStatus::Pending,
                'payment_method' => 'cashier',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'service_charge' => $service,
                'total' => $subtotal + $tax + $service,
            ], $attrs));

            foreach ($lines as $l) {
                $item = $order->items()->create([
                    'product_id' => $l['product']->id,
                    'product_name' => $l['product']->name,
                    'unit_price' => $l['unit'],
                    'quantity' => $l['qty'],
                    'subtotal' => $l['unit'] * $l['qty'],
                    'notes' => $l['notes'],
                ]);
                $item->options()->createMany($l['options']->map(fn ($o) => ['option_name' => $o->name, 'extra_price' => $o->extra_price])->all());
            }

            return $order;
        });
    }

    private function lines(array $items)
    {
        $products = Product::with('optionGroups.options', 'category')
            ->whereIn('id', collect($items)->pluck('product_id'))->get()->keyBy('id');

        return collect($items)->values()->map(function (array $item, int $i) use ($products) {
            $product = $products->get($item['product_id']);
            if (! $product || ! $product->is_available || ! $product->category->is_active) {
                throw ValidationException::withMessages(["items.$i" => 'Menu ini sedang tidak tersedia.']);
            }

            $chosen = collect($item['option_ids'] ?? [])->map(fn ($id) => (int) $id)->unique();
            $options = collect();
            foreach ($product->optionGroups as $group) {
                $picked = $group->options->whereIn('id', $chosen);
                if (($group->is_required && $picked->isEmpty()) || ($group->type === 'single' && $picked->count() > 1)) {
                    throw ValidationException::withMessages(["items.$i" => "Pilih {$group->name} untuk {$product->name}."]);
                }
                $options = $options->merge($picked);
            }
            if ($options->count() !== $chosen->count()) {
                throw ValidationException::withMessages(["items.$i" => 'Opsi tidak cocok dengan menu.']);
            }

            return [
                'product' => $product,
                'options' => $options,
                'unit' => $product->price + $options->sum('extra_price'),
                'qty' => (int) $item['quantity'],
                'notes' => $item['notes'] ?? null,
            ];
        });
    }
}
