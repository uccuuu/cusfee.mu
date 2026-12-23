<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Models\CafeTable;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $order = (new PlaceOrder)($data['items'], $table, 'qr', [
            'customer_name' => $data['customer_name'] ?? null,
            'notes' => $data['notes'] ?? null,
            'expires_at' => now()->addMinutes(self::EXPIRES_MINUTES),
        ]);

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
