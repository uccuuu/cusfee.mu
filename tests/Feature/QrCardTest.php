<?php

namespace Tests\Feature;

use App\Models\CafeTable;
use App\Models\User;
use Database\Seeders\TableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrCardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_print_page(): void
    {
        $this->get('/admin/qr/print')->assertRedirect('/admin/login');
    }

    public function test_staff_prints_cards_with_table_urls(): void
    {
        $this->seed(TableSeeder::class);
        $table = CafeTable::where('name', '05')->first();
        $this->actingAs(User::factory()->create());

        $this->get('/admin/qr/print?ids='.$table->id)
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee('Meja')
            ->assertDontSee('Bar 1');

        $this->get('/admin/qr/print')->assertOk()->assertSee('Bar 1')->assertSee('Ambil di');
        $this->get('/admin/cafe-tables')->assertOk();
    }

    public function test_tokens_are_unique_and_random(): void
    {
        $this->seed(TableSeeder::class);
        $tokens = CafeTable::pluck('qr_token');
        $this->assertSame($tokens->count(), $tokens->unique()->count());
        $this->assertTrue($tokens->every(fn ($t) => strlen($t) === 24));
    }
}
