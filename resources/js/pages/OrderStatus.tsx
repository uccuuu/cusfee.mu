import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import Logo from '@/components/Logo';
import { rupiah } from '@/lib/format';
import type { Shop } from '@/types';

type Order = {
    code: string;
    status: 'pending' | 'paid' | 'processing' | 'ready' | 'completed' | 'cancelled';
    status_label: string;
    pickup: boolean;
    queue_number: string | null;
    customer_name: string | null;
    table: string | null;
    subtotal: number;
    tax: number;
    service_charge: number;
    total: number;
    expires_at: string | null;
    created_at: string;
    items: { name: string; quantity: number; subtotal: number; options: string[]; notes: string | null }[];
};

const STEPS = ['paid', 'processing', 'ready'] as const;
const STEP_LABEL = { paid: 'Diterima', processing: 'Diproses', ready: 'Siap' };

export default function OrderStatus({ shop, order, canOrderAgain }: { shop: Shop; order: Order; canOrderAgain: boolean }) {
    // shortcut: status diperbarui dengan polling 5 detik; ganti ke Reverb (websocket) di F06 bila server sudah siap.
    useEffect(() => {
        if (['completed', 'cancelled'].includes(order.status)) return;
        const t = setInterval(() => router.reload({ only: ['order'] }), 5000);
        return () => clearInterval(t);
    }, [order.status]);

    const minutesLeft = useMinutesLeft(order.expires_at);
    const stepIndex = STEPS.indexOf(order.status as (typeof STEPS)[number]);
    const done = order.status === 'completed';

    return (
        <>
            <Head title={`Pesanan ${order.queue_number ?? order.code}`} />
            <header className="wrap flex h-16 items-center justify-between">
                <Logo size={26} />
                <span className="font-mono text-[13px] text-mocha">{order.code}</span>
            </header>

            <main className="wrap mx-auto flex max-w-[520px] flex-col gap-6 pt-4 pb-16">
                <section data-enter aria-live="polite" className="flex flex-col gap-3">
                    <p className="font-mono text-[13px] text-mocha uppercase">{order.pickup ? 'Nomor antrean' : 'Diantar ke'}</p>
                    <h1 className="font-display text-[clamp(3.4rem,16vw,5.5rem)] leading-[0.9] font-extrabold tracking-[-0.05em]">
                        {order.pickup ? order.queue_number : order.table}
                    </h1>
                    <p className={`text-[18px] font-semibold ${order.status === 'ready' ? 'ready-pop text-accent' : ''}`}>{headline(order, minutesLeft)}</p>
                </section>

                {order.status !== 'cancelled' && order.status !== 'pending' && (
                    <ol className="grid grid-cols-3 gap-2" aria-label="Progres pesanan">
                        {STEPS.map((s, i) => (
                            <li key={s} className="flex flex-col gap-2">
                                <span className={`h-2 rounded-full transition-colors duration-500 ${done || i <= stepIndex ? 'bg-espresso' : 'bg-latte'}`} />
                                <span className={`font-mono text-[12px] ${done || i <= stepIndex ? 'text-espresso' : 'text-mocha'}`}>{STEP_LABEL[s]}</span>
                            </li>
                        ))}
                    </ol>
                )}

                <div className="receipt bg-white px-5 pt-5 font-mono text-[14px]">
                    <p className="text-center font-bold">{shop.shop_name}</p>
                    <p className="text-center text-[12px] text-mocha">
                        {order.created_at} · {order.code}
                    </p>
                    <div className="my-3 border-t border-dashed border-espresso" />
                    <ul className="flex flex-col gap-3">
                        {order.items.map((i, n) => (
                            <li key={n}>
                                <div className="flex justify-between gap-3">
                                    <span>
                                        {i.quantity}x {i.name}
                                    </span>
                                    <span>{rupiah(i.subtotal).replace('Rp', '')}</span>
                                </div>
                                {(i.options.length > 0 || i.notes) && <p className="text-[12px] text-mocha">{[...i.options, i.notes].filter(Boolean).join(', ')}</p>}
                            </li>
                        ))}
                    </ul>
                    <div className="my-3 border-t border-dashed border-espresso" />
                    <div className="flex justify-between text-[16px] font-bold">
                        <span>TOTAL</span>
                        <span>{rupiah(order.total)}</span>
                    </div>
                    <p className="mt-2 text-center text-[12px] text-mocha">{order.status === 'pending' ? 'belum dibayar' : order.status === 'cancelled' ? 'dibatalkan' : 'lunas'}</p>
                </div>

                {canOrderAgain && (
                    <Link href="/pesan" className="btn btn-ghost">
                        Tambah pesanan
                    </Link>
                )}
            </main>
        </>
    );
}

function headline(o: Order, minutesLeft: number | null) {
    switch (o.status) {
        case 'pending':
            return `Tunjukkan kode ${o.code.slice(-5)} ke kasir untuk bayar${minutesLeft !== null ? `, sebelum ${minutesLeft} menit lagi` : ''}.`;
        case 'paid':
            return 'Pesanan diterima, sebentar lagi diproses barista.';
        case 'processing':
            return 'Barista sedang menyiapkan pesananmu.';
        case 'ready':
            return o.pickup ? `${o.customer_name ?? 'Pesananmu'}, pesanan siap diambil di bar!` : 'Pesanan siap, sedang diantar ke mejamu!';
        case 'completed':
            return 'Selamat menikmati.';
        default:
            return 'Pesanan dibatalkan karena belum dibayar. Silakan pesan lagi.';
    }
}

function useMinutesLeft(iso: string | null) {
    const calc = () => (iso ? Math.max(0, Math.ceil((Date.parse(iso) - Date.now()) / 60000)) : null);
    const [m, setM] = useState(calc);
    useEffect(() => {
        const t = setInterval(() => setM(calc()), 15000);
        return () => clearInterval(t);
    });
    return m;
}
