<?php

namespace App\Filament\Pages;

use App\Enums\OrderStatus;
use App\Models\Order;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;

/** Papan pesanan barista: kolom per status, diperbarui tiap 5 detik. */
class OrderBoard extends Page
{
    protected string $view = 'filament.pages.order-board';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?int $navigationSort = -1;

    protected static ?string $title = 'Papan pesanan';

    protected static ?string $navigationLabel = 'Papan pesanan';

    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = 'full';

    /** Status → status berikutnya. */
    private const NEXT = [
        'pending' => OrderStatus::Paid,
        'paid' => OrderStatus::Processing,
        'processing' => OrderStatus::Ready,
        'ready' => OrderStatus::Completed,
    ];

    public function getColumns(): Collection
    {
        $orders = Order::with('items.options', 'table')
            ->whereIn('status', array_keys(self::NEXT))
            ->where('created_at', '>=', now()->subDay())
            ->oldest()
            ->get()
            ->groupBy(fn (Order $o) => $o->status->value);

        return collect([
            'pending' => ['Menunggu bayar', 'Tandai lunas'],
            'paid' => ['Masuk', 'Proses'],
            'processing' => ['Diproses', 'Siap'],
            'ready' => ['Siap', 'Selesai'],
        ])->map(fn ($meta, $status) => ['title' => $meta[0], 'action' => $meta[1], 'orders' => $orders->get($status, collect())]);
    }

    /** Atomik: hanya berpindah bila status masih sama dengan yang dilihat staf (hindari klik ganda melompati tahap). */
    public function advance(int $id, string $from): void
    {
        $next = self::NEXT[$from] ?? null;
        if ($next) {
            Order::whereKey($id)->where('status', $from)
                ->update(['status' => $next] + ($next === OrderStatus::Paid ? ['paid_at' => now()] : []));
        }
    }

    public function cancel(int $id): void
    {
        $changed = Order::whereKey($id)->whereIn('status', [OrderStatus::Pending, OrderStatus::Paid])
            ->update(['status' => OrderStatus::Cancelled]);
        if ($changed) {
            Notification::make()->title('Pesanan dibatalkan')->send();
        }
    }
}
