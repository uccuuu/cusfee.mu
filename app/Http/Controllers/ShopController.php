<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Inertia\Inertia;
use Inertia\Response;

/** Mode profil: halaman yang dibuka lewat tautan biasa, tanpa QR. */
class ShopController extends Controller
{
    public function home(): Response
    {
        $best = Product::bestSellerIds();
        $featured = Product::with('category')->where('is_available', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->get()
            ->sortBy(fn (Product $p) => [array_search($p->id, $best, true) === false ? 1 : 0, $p->barista_note ? 0 : 1, $p->sort_order])
            ->take(4)->values();

        return Inertia::render('Home', [
            'shop' => self::shop(),
            'featured' => $featured->map(fn (Product $p) => self::card($p)),
        ]);
    }

    public function menu(): Response
    {
        return Inertia::render('Menu', [
            'shop' => self::shop(),
            'categories' => self::catalog(),
        ]);
    }

    public static function shop(): array
    {
        return collect(['shop_name', 'address', 'opening_hours', 'instagram', 'tax_percent', 'service_percent'])
            ->mapWithKeys(fn ($k) => [$k => Setting::get($k)])->all();
    }

    public static function catalog(): array
    {
        return Category::query()->where('is_active', true)->orderBy('sort_order')
            ->with(['products.optionGroups.options', 'products.category'])
            ->get()
            ->map(fn (Category $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'photo_type' => $c->photo_type->value,
                'products' => $c->products->map(fn (Product $p) => self::card($p, withOptions: true))->values(),
            ])->filter(fn ($c) => count($c['products']) > 0)->values()->all();
    }

    public static function card(Product $p, bool $withOptions = false): array
    {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'description' => $p->description,
            'price' => $p->price,
            'image' => $p->image ? asset('storage/'.$p->image) : null,
            'photo_type' => $p->category->photo_type->value,
            'label' => $p->label(),
            // Catatan barista disembunyikan saat menu habis.
            'barista_note' => $p->is_available ? $p->barista_note : null,
            'is_available' => $p->is_available,
        ] + ($withOptions ? ['option_groups' => $p->optionGroups->map(fn ($g) => [
            'id' => $g->id,
            'name' => $g->name,
            'type' => $g->type,
            'is_required' => $g->is_required,
            'options' => $g->options->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'extra_price' => $o->extra_price])->values(),
        ])->values()] : []);
    }
}
