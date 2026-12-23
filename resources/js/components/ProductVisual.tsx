import type { Product } from '@/types';

/**
 * Foto produk tanpa background di atas latar netral (latte).
 * Sebelum admin mengunggah foto, tampil siluet gelas/piring sebagai pengganti.
 */
export default function ProductVisual({ product, className = '' }: { product: Product; className?: string }) {
    return (
        <div className={`relative flex items-end justify-center overflow-hidden bg-latte ${className}`}>
            {product.image ? (
                <img
                    src={product.image}
                    alt={product.name}
                    loading="lazy"
                    className="photo-zoom relative h-[86%] w-auto object-contain drop-shadow-[0_14px_14px_rgba(31,26,23,0.18)]"
                />
            ) : (
                <Silhouette type={product.photo_type} name={product.name} />
            )}
        </div>
    );
}

function Silhouette({ type, name }: { type: Product['photo_type']; name: string }) {
    return (
        <svg viewBox="0 0 120 120" role="img" aria-label={`Foto ${name} belum tersedia`} className="photo-zoom h-[78%] w-auto text-crema">
            <ellipse cx="60" cy="112" rx="30" ry="4" fill="currentColor" opacity="0.5" />
            {type === 'drink' ? (
                <g fill="currentColor">
                    <path d="M36 28h48l-6 80H42z" opacity="0.55" />
                    <path d="M38.6 56h42.8l-3.9 52H42.5z" />
                    <rect x="62" y="6" width="5" height="40" rx="2" />
                </g>
            ) : (
                <g fill="currentColor">
                    <ellipse cx="60" cy="92" rx="50" ry="14" opacity="0.55" />
                    <ellipse cx="60" cy="86" rx="32" ry="10" />
                </g>
            )}
        </svg>
    );
}
