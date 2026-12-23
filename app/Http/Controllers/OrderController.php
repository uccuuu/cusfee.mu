<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\CafeTable;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/** Mode pesan: hanya aktif setelah pelanggan scan QR meja/umum. */
class OrderController extends Controller
{
    public const EXPIRES_MINUTES = 15;

    /** /t/{token}: simpan meja di sesi lalu buka menu pesan. */
    public function enter(Request $request, string $token): RedirectResponse
    {
        $table = CafeTable::where('qr_token', $token)->where('is_active', true)->first();
        abort_unless($table, 404, 'QR ini sudah tidak berlaku. Minta QR baru ke kasir.');

        $request->session()->put('table_id', $table->id);

        return redirect()->route('order.menu');
    }

    public function menu(Request $request): Response|RedirectResponse
    {
        $table = $this->table($request);
        if (! $table) {
            return redirect()->route('menu');
        }

        return Inertia::render('Order', [
            'shop' => ShopController::shop(),
            'categories' => ShopController::catalog(),
            'table' => ['label' => $table->label, 'name' => $table->name, 'pickup' => $table->isGeneral()],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $table = $this->table($request);
        abort_unless($table, 403, 'Scan QR di meja dulu untuk memesan.');

        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'items.*.option_ids' => ['array', 'max:10'],
            'items.*.option_ids.*' => ['integer'],
            'items.*.notes' => ['nullable', 'string', 'max:120'],
            'customer_name' => [$table->isGeneral() ? 'required' : 'nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:200'],
        ], [], ['customer_name' => 'nama panggilan']);

        $products = Product::with('optionGroups.options', 'category')
            ->whereIn('id', collect($data['items'])->pluck('product_id'))->get()->keyBy('id');

        // Harga selalu dihitung ulang di server; harga dari browser tidak dipakai.
        $lines = collect($data['items'])->map(function (array $item, int $i) use ($products) {
            $product = $products->get($item['product_id']);
            if (! $product || ! $product->is_available || ! $product->category->is_active) {
                throw ValidationException::withMessages(["items.$i" => 'Menu ini sedang tidak tersedia.']);
            }

            $chosen = collect($item['option_ids'] ?? [])->unique();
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

            $unit = $product->price + $options->sum('extra_price');

            return compact('product', 'options', 'unit') + ['qty' => $item['quantity'], 'notes' => $item['notes'] ?? null];
        });

        $subtotal = $lines->sum(fn ($l) => $l['unit'] * $l['qty']);
        $tax = intdiv($subtotal * (int) Setting::get('tax_percent'), 100);
        $service = intdiv($subtotal * (int) Setting::get('service_percent'), 100);

        $order = DB::transaction(function () use ($table, $data, $lines, $subtotal, $tax, $service) {
            $order = Order::create([
                'code' => 'CF-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'cafe_table_id' => $table->id,
                'source' => 'qr',
                'serving_method' => $table->isGeneral() ? 'pickup' : 'delivered',
                // shortcut: nomor antrean dihitung dari jumlah pesanan pickup hari ini; bisa dobel saat dua pesanan masuk di detik yang sama, pakai counter atomik kalau ramai.
                'queue_number' => $table->isGeneral()
                    ? 'A-'.str_pad((string) (Order::whereDate('created_at', today())->where('serving_method', 'pickup')->count() + 1), 3, '0', STR_PAD_LEFT)
                    : null,
                'customer_name' => $data['customer_name'] ?? null,
                'status' => OrderStatus::Pending,
                'payment_method' => 'cashier',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'service_charge' => $service,
                'total' => $subtotal + $tax + $service,
                'notes' => $data['notes'] ?? null,
                'expires_at' => now()->addMinutes(self::EXPIRES_MINUTES),
            ]);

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

        $request->session()->push('my_orders', $order->code);

        return redirect()->route('order.show', $order->code);
    }

    public function show(Request $request, string $code): Response
    {
        // Pesanan hanya bisa dilihat dari HP yang memesannya.
        abort_unless(in_array($code, $request->session()->get('my_orders', []), true), 404);

        $order = Order::with('items.options', 'table')->where('code', $code)->firstOrFail();

        return Inertia::render('OrderStatus', [
            'shop' => ShopController::shop(),
            'canOrderAgain' => (bool) $this->table($request),
            'order' => [
                'code' => $order->code,
                'status' => $order->status->value,
                'status_label' => $order->status->label(),
                'pickup' => $order->serving_method === 'pickup',
                'queue_number' => $order->queue_number,
                'customer_name' => $order->customer_name,
                'table' => $order->table ? trim($order->table->label.' '.$order->table->name) : null,
                'subtotal' => $order->subtotal,
                'tax' => $order->tax,
                'service_charge' => $order->service_charge,
                'total' => $order->total,
                'expires_at' => $order->expires_at?->toIso8601String(),
                'created_at' => $order->created_at->format('H.i'),
                'items' => $order->items->map(fn ($i) => [
                    'name' => $i->product_name,
                    'quantity' => $i->quantity,
                    'subtotal' => $i->subtotal,
                    'options' => $i->options->pluck('option_name'),
                    'notes' => $i->notes,
                ]),
            ],
        ]);
    }

    private function table(Request $request): ?CafeTable
    {
        $id = $request->session()->get('table_id');

        return $id ? CafeTable::where('id', $id)->where('is_active', true)->first() : null;
    }
}
