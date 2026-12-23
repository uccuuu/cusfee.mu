import { Head, router } from '@inertiajs/react';
import { useEffect, useMemo, useState } from 'react';
import Logo from '@/components/Logo';
import OptionSheet, { type CartLine } from '@/components/OptionSheet';
import ProductCard from '@/components/ProductCard';
import Sheet from '@/components/Sheet';
import { rupiah, rupiahShort } from '@/lib/format';
import type { Category, Product, Shop } from '@/types';

type Props = { shop: Shop; categories: Category[]; table: { label: string; name: string; pickup: boolean } };

const STORE = 'cusfee-cart';

/** Mode pesan setelah scan QR: menu + keranjang berbentuk struk. */
export default function Order({ shop, categories, table }: Props) {
    const [selected, setSelected] = useState<Product | null>(null);
    const [cart, setCart] = useState<CartLine[]>(() => {
        try {
            return JSON.parse(sessionStorage.getItem(STORE) ?? '[]');
        } catch {
            return [];
        }
    });
    const [cartOpen, setCartOpen] = useState(false);
    const [bump, setBump] = useState(0);
    const [name, setName] = useState('');
    const [notes, setNotes] = useState('');
    const [errors, setErrors] = useState<Record<string, string>>({});
    const [sending, setSending] = useState(false);

    useEffect(() => {
        try {
            sessionStorage.setItem(STORE, JSON.stringify(cart));
        } catch {
            /* penyimpanan browser penuh/diblokir: keranjang tetap jalan di memori */
        }
    }, [cart]);

    const count = cart.reduce((s, l) => s + l.quantity, 0);
    const subtotal = cart.reduce((s, l) => s + l.unit * l.quantity, 0);
    const tax = Math.floor((subtotal * Number(shop.tax_percent)) / 100);
    const service = Math.floor((subtotal * Number(shop.service_percent)) / 100);
    const optionName = useMemo(() => {
        const m = new Map<number, string>();
        categories.forEach((c) => c.products.forEach((p) => p.option_groups?.forEach((g) => g.options.forEach((o) => m.set(o.id, o.name)))));
        return m;
    }, [categories]);

    const add = (line: CartLine) => {
        setCart((cur) => {
            const same = cur.find((l) => l.key === line.key);
            return same ? cur.map((l) => (l.key === line.key ? { ...l, quantity: Math.min(20, l.quantity + line.quantity) } : l)) : [...cur, line];
        });
        setSelected(null);
        setBump((b) => b + 1);
    };
    const changeQty = (key: string, d: number) =>
        setCart((cur) => cur.flatMap((l) => (l.key !== key ? [l] : l.quantity + d <= 0 ? [] : [{ ...l, quantity: Math.min(20, l.quantity + d) }])));

    const submit = () => {
        setSending(true);
        router.post(
            '/pesan',
            {
                items: cart.map((l) => ({ product_id: l.product.id, quantity: l.quantity, option_ids: l.optionIds, notes: l.notes || null })),
                customer_name: name || null,
                notes: notes || null,
            },
            {
                onSuccess: () => {
                    setCart([]);
                    sessionStorage.removeItem(STORE);
                },
                onError: (e) => setErrors(e),
                onFinish: () => setSending(false),
            },
        );
    };

    const where = table.pickup ? 'Ambil di bar' : `${table.label} ${table.name}`;

    return (
        <>
            <Head title={`Pesan · ${where}`} />
            <header className="wrap flex h-16 items-center justify-between">
                <Logo size={26} />
                <span className="rounded-full bg-latte px-3.5 py-2 font-mono text-[13px] font-bold">{where}</span>
            </header>

            <section className="wrap pt-6 pb-4">
                <h1 data-enter className="font-display text-[clamp(2.2rem,7vw,4rem)] leading-[0.95] font-extrabold tracking-[-0.045em]">
                    <span>{table.pickup ? 'pesan, lalu ambil di bar.' : 'pesan dari meja, kami antar.'}</span>
                </h1>
            </section>

            <nav aria-label="Kategori menu" className="sticky top-0 z-30 border-y border-crema bg-oat/95 backdrop-blur">
                <div className="wrap flex gap-2 overflow-x-auto py-3">
                    {categories.map((c) => (
                        <a key={c.id} href={`#${c.slug}`} className="btn btn-ghost min-h-11 shrink-0 px-4 text-[14px]">
                            {c.name}
                        </a>
                    ))}
                </div>
            </nav>

            <main className="pb-36">
                {categories.map((c) => (
                    <section key={c.id} id={c.slug} className="wrap scroll-mt-20 pt-10">
                        <h2 className="font-display text-[28px] leading-none font-extrabold tracking-[-0.04em]">{c.name.toLowerCase()}</h2>
                        <div className="mt-5 grid grid-cols-2 gap-x-3 gap-y-7 sm:gap-6 lg:grid-cols-4">
                            {c.products.map((p) => (
                                <ProductCard key={p.id} product={p} onSelect={setSelected} />
                            ))}
                        </div>
                    </section>
                ))}
            </main>

            {count > 0 && (
                <div className="fixed inset-x-0 bottom-0 z-40 p-3 sm:p-5">
                    <button
                        key={bump}
                        type="button"
                        onClick={() => setCartOpen(true)}
                        className="btn btn-solid cart-bump mx-auto flex min-h-14 w-full max-w-[480px] justify-between px-6 shadow-[0_18px_40px_-16px_rgba(31,26,23,0.6)]"
                    >
                        <span>
                            {count} item · <span className="font-mono">{rupiahShort(subtotal)}</span>
                        </span>
                        <span>Lihat struk →</span>
                    </button>
                </div>
            )}

            <OptionSheet product={selected} onClose={() => setSelected(null)} onAdd={add} />

            <Sheet open={cartOpen} onClose={() => setCartOpen(false)} label="Struk pesanan">
                <div className="p-5">
                    <div className="flex items-center justify-between">
                        <h2 className="font-display text-[26px] font-extrabold tracking-[-0.03em]">struk pesananmu</h2>
                        <button type="button" onClick={() => setCartOpen(false)} aria-label="Tutup" className="btn size-11 min-h-11 p-0 text-[20px]">
                            ×
                        </button>
                    </div>

                    <div className="receipt mt-4 bg-white px-5 pt-5 font-mono text-[14px]">
                        <p className="text-center font-bold">{shop.shop_name}</p>
                        <p className="text-center text-[12px] text-mocha">{where}</p>
                        <div className="my-3 border-t border-dashed border-espresso" />
                        <ul className="flex flex-col gap-4">
                            {cart.map((l) => (
                                <li key={l.key}>
                                    <div className="flex justify-between gap-3">
                                        <span>{l.product.name}</span>
                                        <span>{rupiah(l.unit * l.quantity).replace('Rp', '')}</span>
                                    </div>
                                    {(l.optionIds.length > 0 || l.notes) && (
                                        <p className="text-[12px] text-mocha">{[...l.optionIds.map((id) => optionName.get(id)), l.notes].filter(Boolean).join(', ')}</p>
                                    )}
                                    <div className="mt-1.5 flex items-center gap-1 font-sans">
                                        <button type="button" onClick={() => changeQty(l.key, -1)} aria-label={`Kurangi ${l.product.name}`} className="btn size-11 min-h-11 border-[1.5px] border-crema p-0">
                                            −
                                        </button>
                                        <span className="w-8 text-center font-mono font-bold">{l.quantity}</span>
                                        <button type="button" onClick={() => changeQty(l.key, 1)} aria-label={`Tambah ${l.product.name}`} className="btn size-11 min-h-11 border-[1.5px] border-crema p-0">
                                            +
                                        </button>
                                    </div>
                                </li>
                            ))}
                        </ul>
                        <div className="my-3 border-t border-dashed border-espresso" />
                        <dl className="flex flex-col gap-1">
                            <div className="flex justify-between">
                                <dt>Subtotal</dt>
                                <dd>{rupiah(subtotal)}</dd>
                            </div>
                            {tax > 0 && (
                                <div className="flex justify-between text-mocha">
                                    <dt>Pajak {shop.tax_percent}%</dt>
                                    <dd>{rupiah(tax)}</dd>
                                </div>
                            )}
                            {service > 0 && (
                                <div className="flex justify-between text-mocha">
                                    <dt>Service {shop.service_percent}%</dt>
                                    <dd>{rupiah(service)}</dd>
                                </div>
                            )}
                            <div className="mt-1 flex justify-between text-[16px] font-bold">
                                <dt>TOTAL</dt>
                                <dd>{rupiah(subtotal + tax + service)}</dd>
                            </div>
                        </dl>
                    </div>

                    <div className="mt-5 flex flex-col gap-4">
                        {table.pickup && (
                            <label className="flex flex-col gap-2">
                                <span className="font-semibold">Nama panggilan</span>
                                <input
                                    value={name}
                                    onChange={(e) => {
                                        setName(e.target.value);
                                        setErrors((x) => ({ ...x, customer_name: '' }));
                                    }}
                                    maxLength={40}
                                    autoComplete="given-name"
                                    aria-invalid={!!errors.customer_name}
                                    aria-describedby="name-error"
                                    placeholder="Yusuf"
                                    className="min-h-12 rounded-[12px] border-[1.5px] border-crema bg-white px-4 text-[16px] outline-none focus:border-espresso"
                                />
                                {errors.customer_name && (
                                    <span id="name-error" className="text-[14px] text-[#b3261e]">
                                        {errors.customer_name}
                                    </span>
                                )}
                            </label>
                        )}
                        <label className="flex flex-col gap-2">
                            <span className="font-semibold">Catatan untuk barista</span>
                            <input
                                value={notes}
                                onChange={(e) => setNotes(e.target.value)}
                                maxLength={200}
                                placeholder="opsional"
                                className="min-h-12 rounded-[12px] border-[1.5px] border-crema bg-white px-4 text-[16px] outline-none focus:border-espresso"
                            />
                        </label>
                        {Object.entries(errors)
                            .filter(([k, v]) => k !== 'customer_name' && v)
                            .map(([k, v]) => (
                                <p key={k} role="alert" className="text-[14px] text-[#b3261e]">
                                    {v}
                                </p>
                            ))}
                        <p className="text-[14px] text-mocha">Bayar di kasir setelah memesan. Pesanan diproses barista setelah lunas.</p>
                        <button type="button" disabled={sending || count === 0} onClick={submit} className="btn btn-solid min-h-14 disabled:opacity-60">
                            {sending ? 'Mengirim…' : `Pesan sekarang · ${rupiahShort(subtotal + tax + service)}`}
                        </button>
                    </div>
                </div>
            </Sheet>
        </>
    );
}
