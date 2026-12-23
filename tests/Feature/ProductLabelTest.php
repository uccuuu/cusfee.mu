<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductLabelTest extends TestCase
{
    use RefreshDatabase;

    public function test_label_follows_priority_habis_baru_best_seller(): void
    {
        $category = Category::create(['name' => 'Kopi', 'slug' => 'kopi']);
        $old = ['created_at' => now()->subMonths(2)];
        $best = $category->products()->create(['name' => 'a', 'slug' => 'a', 'price' => 1000] + $old);
        $new = $category->products()->create(['name' => 'c', 'slug' => 'c', 'price' => 1000]);

        $order = Order::create(['code' => 'X1', 'status' => OrderStatus::Completed, 'subtotal' => 1, 'total' => 1]);
        $order->items()->create(['product_id' => $best->id, 'product_name' => 'a', 'unit_price' => 1, 'quantity' => 5, 'subtotal' => 5]);

        $this->assertSame('best seller', $best->label());
        $this->assertSame('baru', $new->label());

        $best->is_available = false;
        $this->assertSame('habis', $best->label());
    }
}
