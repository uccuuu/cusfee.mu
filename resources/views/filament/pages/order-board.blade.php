@php($columns = $this->getColumns())
<x-filament-panels::page>
    <div
        wire:poll.5s
        x-data="{
            seen: {{ $columns['paid']['orders']->count() + $columns['pending']['orders']->count() }},
            beep() {
                try {
                    const a = new (window.AudioContext || window.webkitAudioContext)(), o = a.createOscillator(), g = a.createGain();
                    o.connect(g); g.connect(a.destination); o.frequency.value = 880; g.gain.value = 0.08;
                    o.start(); o.stop(a.currentTime + 0.18);
                } catch (e) {}
            },
        }"
        x-effect="const n = {{ $columns['paid']['orders']->count() + $columns['pending']['orders']->count() }}; if (n > seen) beep(); seen = n"
        class="grid gap-4 md:grid-cols-2 xl:grid-cols-4"
    >
        @foreach ($columns as $status => $col)
            <section class="flex flex-col gap-3 rounded-2xl bg-gray-100 p-3 dark:bg-white/5" aria-label="{{ $col['title'] }}">
                <h2 class="flex items-center justify-between px-1 text-sm font-semibold">
                    {{ $col['title'] }}
                    <span class="rounded-full bg-white px-2 py-0.5 font-mono text-xs dark:bg-white/10">{{ $col['orders']->count() }}</span>
                </h2>

                @forelse ($col['orders'] as $order)
                    @php($waited = (int) $order->created_at->diffInMinutes(now()))
                    <article wire:key="order-{{ $order->id }}" class="rounded-xl bg-white p-4 font-mono text-[13px] shadow-sm ring-1 dark:bg-gray-900 {{ $status !== 'ready' && $waited >= 10 ? 'ring-2 ring-danger-500' : 'ring-gray-200 dark:ring-white/10' }}">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-base font-bold leading-tight">
                                @if ($order->serving_method === 'pickup')
                                    Ambil di bar · {{ $order->queue_number }}
                                @else
                                    Antar ke {{ $order->table?->label }} {{ $order->table?->name }}
                                @endif
                            </p>
                            <span class="shrink-0 {{ $waited >= 10 && $status !== 'ready' ? 'text-danger-600 font-bold' : 'text-gray-500' }}">{{ $waited }} mnt</span>
                        </div>
                        <p class="text-gray-500">{{ $order->code }}{{ $order->customer_name ? ' · '.$order->customer_name : '' }} · {{ $order->source === 'cashier' ? 'kasir' : 'QR' }}</p>

                        <ul class="my-3 flex flex-col gap-1.5 border-y border-dashed border-gray-300 py-3 dark:border-white/20">
                            @foreach ($order->items as $item)
                                <li>
                                    <span class="font-bold">{{ $item->quantity }}x</span> {{ $item->product_name }}
                                    @if ($item->options->isNotEmpty() || $item->notes)
                                        <span class="block pl-6 text-gray-500">{{ $item->options->pluck('option_name')->push($item->notes)->filter()->join(', ') }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        @if ($order->notes)
                            <p class="mb-3 text-warning-700 dark:text-warning-400">Catatan: {{ $order->notes }}</p>
                        @endif

                        <p class="mb-3 flex justify-between font-bold"><span>Total</span><span>Rp{{ number_format($order->total, 0, ',', '.') }}</span></p>
                        <div class="flex gap-2">
                            @if (in_array($status, ['pending', 'paid']))
                                <x-filament::button size="sm" color="gray" class="flex-1" wire:click="cancel({{ $order->id }})" wire:confirm="Batalkan pesanan {{ $order->code }}?">Batal</x-filament::button>
                            @endif
                            <x-filament::button size="sm" class="flex-[2]" wire:click="advance({{ $order->id }}, '{{ $status }}')">{{ $col['action'] }}</x-filament::button>
                        </div>
                    </article>
                @empty
                    <p class="px-1 py-6 text-center text-sm text-gray-500">Belum ada pesanan.</p>
                @endforelse
            </section>
        @endforeach
    </div>
</x-filament-panels::page>
