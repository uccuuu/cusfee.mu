<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\CafeTable;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\MenuSeeder;
use Database\Seeders\TableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private Product $latte;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([MenuSeeder::class, TableSeeder::class]);
        $this->latte = Product::with('optionGroups.options')->where('slug', 'iced-kopi-susu')->first();
    }

    /** Pilih opsi pertama tiap grup wajib, plus "Extra shot". */
    private function pickOptions(bool $withExtra = true): array
    {
        $ids = $this->latte->optionGroups->where('is_required', true)->map(fn ($g) => $g->options->first()->id)->values();
        if ($withExtra) {
            $ids->push($this->latte->optionGroups->firstWhere('name', 'Tambahan')->options->firstWhere('name', 'Extra shot')->id);
        }

        return $ids->all();
    }

    private function enter(string $name): CafeTable
    {
        $table = CafeTable::where('name', $name)->first();
        $this->get('/t/'.$table->qr_token)->assertRedirect('/pesan');

        return $table;
    }

    public function test_without_qr_order_page_falls_back_to_profile_and_posting_is_refused(): void
    {
        $this->get('/pesan')->assertRedirect('/menu');
        $this->post('/pesan', ['items' => []])->assertForbidden();
        $this->get('/t/'.str_repeat('x', 24))->assertNotFound();
    }

    public function test_table_order_is_priced_on_the_server(): void
    {
        $table = $this->enter('05');
        $this->get('/pesan')->assertOk();

        $this->post('/pesan', ['items' => [[
            'product_id' => $this->latte->id, 'quantity' => 2, 'option_ids' => $this->pickOptions(), 'price' => 1,
        ]]])->assertRedirect();

        $order = Order::with('items.options')->latest('id')->first();
        $this->assertSame($table->id, $order->cafe_table_id);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame((25000 + 5000) * 2, $order->subtotal);
        $this->assertSame(intdiv(60000 * 10, 100), $order->tax);
        $this->assertSame('delivered', $order->serving_method);
        $this->assertCount(4, $order->items->first()->options);

        $this->get('/pesanan/'.$order->code)->assertOk();
    }

    public function test_invalid_choices_are_rejected(): void
    {
        $this->enter('05');

        // Grup wajib tidak dipilih.
        $this->post('/pesan', ['items' => [['product_id' => $this->latte->id, 'quantity' => 1, 'option_ids' => []]]])
            ->assertSessionHasErrors('items.0');

        // Opsi milik menu lain.
        $fries = Product::where('slug', 'nasi-goreng-kampung')->with('optionGroups.options')->first();
        $foreign = $fries->optionGroups->first()->options->first()->id;
        $this->post('/pesan', ['items' => [['product_id' => $this->latte->id, 'quantity' => 1, 'option_ids' => [...$this->pickOptions(false), $foreign]]]])
            ->assertSessionHasErrors('items.0');

        // Menu habis.
        $this->latte->update(['is_available' => false]);
        $this->post('/pesan', ['items' => [['product_id' => $this->latte->id, 'quantity' => 1, 'option_ids' => $this->pickOptions()]]])
            ->assertSessionHasErrors('items.0');

        $this->assertSame(0, Order::count());
    }

    public function test_general_qr_needs_a_name_and_gets_a_queue_number(): void
    {
        $this->enter('Bar');
        $item = ['product_id' => $this->latte->id, 'quantity' => 1, 'option_ids' => $this->pickOptions(false)];

        $this->post('/pesan', ['items' => [$item]])->assertSessionHasErrors('customer_name');
        $this->post('/pesan', ['items' => [$item], 'customer_name' => 'Yusuf'])->assertRedirect();

        $order = Order::latest('id')->first();
        $this->assertSame('pickup', $order->serving_method);
        $this->assertSame('A-001', $order->queue_number);
    }

    public function test_order_page_is_private_to_the_ordering_session(): void
    {
        $this->enter('05');
        $this->post('/pesan', ['items' => [['product_id' => $this->latte->id, 'quantity' => 1, 'option_ids' => $this->pickOptions()]]]);
        $code = Order::latest('id')->value('code');

        $this->flushSession();
        $this->get('/pesanan/'.$code)->assertNotFound();
    }

    public function test_unpaid_orders_expire(): void
    {
        $this->enter('05');
        $this->post('/pesan', ['items' => [['product_id' => $this->latte->id, 'quantity' => 1, 'option_ids' => $this->pickOptions()]]]);

        $this->travel(16)->minutes();
        Artisan::call('schedule:run');

        $this->assertSame(OrderStatus::Cancelled, Order::latest('id')->first()->status);
    }
}
