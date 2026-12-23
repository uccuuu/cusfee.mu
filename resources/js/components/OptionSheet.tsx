import { useState } from 'react';
import { rupiahShort } from '@/lib/format';
import type { Product } from '@/types';
import ProductVisual from './ProductVisual';
import Sheet from './Sheet';

export type CartLine = { key: string; product: Product; optionIds: number[]; quantity: number; notes: string; unit: number };

export const lineUnit = (p: Product, ids: number[]) =>
    p.price + (p.option_groups ?? []).flatMap((g) => g.options).filter((o) => ids.includes(o.id)).reduce((s, o) => s + o.extra_price, 0);

/** Kustomisasi menu sebelum masuk keranjang: harga di tombol berubah langsung. */
export default function OptionSheet({ product, onClose, onAdd }: { product: Product | null; onClose: () => void; onAdd: (l: CartLine) => void }) {
    return (
        <Sheet open={!!product} onClose={onClose} label={product ? `Atur ${product.name}` : 'Atur menu'}>
            {product && <Body key={product.id} product={product} onClose={onClose} onAdd={onAdd} />}
        </Sheet>
    );
}

function Body({ product, onClose, onAdd }: { product: Product; onClose: () => void; onAdd: (l: CartLine) => void }) {
    const groups = product.option_groups ?? [];
    // Pilihan awal: opsi pertama untuk grup wajib.
    const [ids, setIds] = useState<number[]>(groups.filter((g) => g.is_required).map((g) => g.options[0]?.id).filter(Boolean) as number[]);
    const [qty, setQty] = useState(1);
    const [notes, setNotes] = useState('');
    const unit = lineUnit(product, ids);

    const pick = (groupIds: number[], id: number, single: boolean) =>
        setIds((cur) => (single ? [...cur.filter((x) => !groupIds.includes(x)), id] : cur.includes(id) ? cur.filter((x) => x !== id) : [...cur, id]));

    const add = () => {
        const sorted = [...ids].sort((a, b) => a - b);
        onAdd({ key: `${product.id}:${sorted.join(',')}:${notes.trim()}`, product, optionIds: sorted, quantity: qty, notes: notes.trim(), unit });
    };

    return (
        <form
            method="dialog"
            onSubmit={(e) => {
                e.preventDefault();
                add();
            }}
        >
            <div className="relative">
                <ProductVisual product={product} className="aspect-[16/10]" />
                <button type="button" onClick={onClose} aria-label="Tutup" className="btn absolute top-3 right-3 size-11 min-h-11 bg-oat/90 p-0 text-[20px]">
                    ×
                </button>
            </div>
            <div className="flex flex-col gap-6 p-5">
                <div>
                    <h2 className="font-display text-[26px] leading-tight font-extrabold tracking-[-0.03em]">{product.name}</h2>
                    {product.description && <p className="mt-1 text-[15px] text-mocha">{product.description}</p>}
                    {product.barista_note && <p className="mt-2 font-hand text-[21px] text-accent">kata barista: {product.barista_note}</p>}
                </div>

                {groups.map((g) => {
                    const single = g.type === 'single';
                    const gIds = g.options.map((o) => o.id);
                    return (
                        <fieldset key={g.id}>
                            <legend className="mb-2 flex w-full items-baseline justify-between">
                                <span className="font-semibold">{g.name}</span>
                                <span className="font-mono text-[12px] text-mocha">{g.is_required ? 'wajib' : 'opsional'}</span>
                            </legend>
                            <div className="flex flex-wrap gap-2">
                                {g.options.map((o) => {
                                    const on = ids.includes(o.id);
                                    return (
                                        <label
                                            key={o.id}
                                            className={`btn min-h-11 cursor-pointer border-[1.5px] px-4 text-[14px] has-focus-visible:outline-2 has-focus-visible:outline-accent ${
                                                on ? 'border-espresso bg-espresso text-oat' : 'border-crema bg-oat'
                                            }`}
                                        >
                                            <input
                                                type={single ? 'radio' : 'checkbox'}
                                                name={`g${g.id}`}
                                                checked={on}
                                                onChange={() => pick(gIds, o.id, single)}
                                                className="sr-only"
                                            />
                                            {o.name}
                                            {o.extra_price > 0 && <span className="ml-1.5 font-mono text-[12px] opacity-80">+{rupiahShort(o.extra_price)}</span>}
                                        </label>
                                    );
                                })}
                            </div>
                        </fieldset>
                    );
                })}

                <label className="flex flex-col gap-2">
                    <span className="font-semibold">Catatan</span>
                    <input
                        value={notes}
                        onChange={(e) => setNotes(e.target.value)}
                        maxLength={120}
                        placeholder="es dipisah"
                        className="min-h-12 rounded-[12px] border-[1.5px] border-crema bg-white px-4 text-[16px] outline-none focus:border-espresso"
                    />
                </label>

                <div className="sticky bottom-0 -mx-5 flex items-center gap-3 border-t border-crema bg-oat px-5 py-4">
                    <div className="flex items-center rounded-full border-[1.5px] border-crema">
                        <button type="button" onClick={() => setQty((q) => Math.max(1, q - 1))} aria-label="Kurangi" className="btn size-11 min-h-11 p-0 text-[20px]">
                            −
                        </button>
                        <span aria-live="polite" className="w-7 text-center font-mono font-bold">
                            {qty}
                        </span>
                        <button type="button" onClick={() => setQty((q) => Math.min(20, q + 1))} aria-label="Tambah" className="btn size-11 min-h-11 p-0 text-[20px]">
                            +
                        </button>
                    </div>
                    <button type="submit" className="btn btn-solid flex-1">
                        Tambah · {rupiahShort(unit * qty)}
                    </button>
                </div>
            </div>
        </form>
    );
}
