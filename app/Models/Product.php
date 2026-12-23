<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_available' => 'boolean', 'price' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function optionGroups(): BelongsToMany
    {
        return $this->belongsToMany(OptionGroup::class)->orderBy('sort_order');
    }

    /**
     * Satu label per kartu, prioritas: habis > baru > best seller.
     * (promo menyusul bersama fitur promo)
     */
    public function label(): ?string
    {
        return match (true) {
            $this->is_available === false => 'habis',
            $this->created_at?->gt(now()->subDays(14)) => 'baru',
            in_array($this->id, self::bestSellerIds(), true) => 'best seller',
            default => null,
        };
    }

    /** 3 menu terlaris 30 hari terakhir, di-cache 10 menit. */
    public static function bestSellerIds(): array
    {
        return Cache::remember('products.best_sellers', 600, fn () => OrderItem::query()
            ->whereNotNull('product_id')
            ->whereHas('order', fn ($q) => $q
                ->whereIn('status', OrderStatus::sold())
                ->where('created_at', '>=', now()->subDays(30)))
            ->groupBy('product_id')
            ->orderByRaw('SUM(quantity) DESC')
            ->limit(3)
            ->pluck('product_id')
            ->map(fn ($id) => (int) $id)
            ->all());
    }
}
