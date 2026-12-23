<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ShopPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_pages_render_catalog(): void
    {
        $this->seed(MenuSeeder::class);
        Product::where('slug', 'croissant-butter')->update(['is_available' => false]);

        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Home')->has('featured', 4));

        $this->get('/menu')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Menu')
            ->has('categories', 4)
            ->where('categories.3.products.0.label', 'habis')
            ->where('categories.3.products.0.barista_note', null));
    }
}
