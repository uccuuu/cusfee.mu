<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Filament\Pages\Cashier;
use App\Filament\Pages\OrderBoard;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OrderBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_board_moves_an_order_through_every_status(): void
    {
        $this->actingAs(User::factory()->create());
        $order = Order::create(['code' => 'CF-1', 'status' => OrderStatus::Pending, 'subtotal' => 1, 'total' => 1]);

        $this->get('/admin/order-board')->assertOk()->assertSee('CF-1');

        $board = Livewire::test(OrderBoard::class);
        $board->call('advance', $order->id, 'pending');
        $board->call('advance', $order->id, 'pending'); // klik ganda staf lain: tidak melompat ke "Diproses"
        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->paid_at);

        foreach (['paid' => OrderStatus::Processing, 'processing' => OrderStatus::Ready, 'ready' => OrderStatus::Completed] as $from => $expected) {
            $board->call('advance', $order->id, $from);
            $this->assertSame($expected, $order->fresh()->status);
        }
    }

    public function test_cashier_records_a_paid_pickup_order(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs(User::factory()->create());
        $fries = Product::where('slug', 'french-fries')->first();

        Livewire::test(Cashier::class)
            ->set('data.items', [['product_id' => $fries->id, 'quantity' => 2, 'option_ids' => [], 'notes' => null]])
            ->set('data.customer_name', 'Rani')
            ->call('save')
            ->assertHasNoErrors();

        $order = Order::latest('id')->first();
        $this->assertSame(['cashier', 'pickup', 'A-001'], [$order->source, $order->serving_method, $order->queue_number]);
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertSame(44000, $order->subtotal);
    }
}
