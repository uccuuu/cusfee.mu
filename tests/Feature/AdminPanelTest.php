<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_staff_can_open_menu_pages(): void
    {
        $this->seed(MenuSeeder::class);
        $this->actingAs(User::factory()->create());

        foreach (['/admin', '/admin/categories', '/admin/products', '/admin/products/create', '/admin/products/1/edit', '/admin/option-groups', '/admin/option-groups/1/edit'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
