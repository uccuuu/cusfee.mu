import { rupiahShort } from '@/lib/format';
import type { Product } from '@/types';
import ProductVisual from './ProductVisual';

type Props = { product: Product; onSelect?: (p: Product) => void };

/** Kartu menu: label sistem kanan atas, catatan barista kiri bawah, harga gaya kasir. */
export default function ProductCard({ product, onSelect }: Props) {
    const soldOut = !product.is_available;
    const body = (
        <>
            <div className="relative">
                <ProductVisual product={product} className={`aspect-[4/3] rounded-[14px] ${soldOut ? 'opacity-55 grayscale' : ''}`} />
                {product.label && (
                    <span
                        className={`absolute top-2 right-2 rounded-full px-2 py-1 font-mono text-[11px] sm:top-3 sm:right-3 sm:px-2.5 leading-none ${
                            soldOut ? 'bg-espresso text-oat' : 'bg-accent text-oat'
                        }`}
                    >
                        {product.label}
                    </span>
                )}
                {product.barista_note && (
                    <span className="absolute bottom-2 left-3 font-hand text-[16px] leading-none sm:text-[19px] text-accent">{product.barista_note}</span>
                )}
            </div>
            <div className="flex flex-1 flex-col gap-1 px-1 pt-3">
                <h3 className={`font-display text-[16px] leading-tight font-extrabold sm:text-[19px] tracking-[-0.03em] ${soldOut ? 'text-mocha' : ''}`}>{product.name}</h3>
                {product.description && <p className="line-clamp-2 text-[13px] leading-snug text-mocha sm:text-[14px]">{product.description}</p>}
                <div className="mt-auto flex items-center justify-between border-t border-dashed border-crema pt-2.5">
                    <span className={`font-mono text-[15px] font-bold ${soldOut ? 'text-mocha' : ''}`}>{rupiahShort(product.price)}</span>
                    {onSelect && !soldOut && (
                        <span className="rounded-full bg-espresso px-3.5 py-1.5 text-[13px] font-semibold text-oat">+ tambah</span>
                    )}
                </div>
            </div>
        </>
    );

    if (onSelect && !soldOut) {
        return (
            <button type="button" onClick={() => onSelect(product)} className="card-lift flex flex-col text-left" aria-label={`Tambah ${product.name}`}>
                {body}
            </button>
        );
    }

    return <article className="flex flex-col">{body}</article>;
}
