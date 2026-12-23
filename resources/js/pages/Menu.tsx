import { Head } from '@inertiajs/react';
import ProductCard from '@/components/ProductCard';
import SiteLayout from '@/layouts/SiteLayout';
import type { Category, Shop } from '@/types';

type Props = { shop: Shop; categories: Category[] };

/** Katalog mode profil: hanya dilihat. Memesan hanya lewat QR di meja. */
export default function Menu({ shop, categories }: Props) {
    return (
        <SiteLayout shop={shop}>
            <Head title="Menu" />

            <section className="wrap pt-10 pb-6">
                <h1 data-enter className="font-display text-[clamp(2.6rem,7vw,5rem)] leading-[0.95] font-extrabold tracking-[-0.045em]">
                    <span>menu {shop.shop_name}.</span>
                </h1>
                <p className="mt-4 max-w-[36rem] text-[17px] text-mocha">Mau pesan? Scan QR di mejamu, menu ini terbuka lengkap dengan tombol pesan.</p>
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

            {categories.map((c) => (
                <section key={c.id} id={c.slug} className="wrap scroll-mt-20 pt-14">
                    <h2 className="font-display text-[32px] leading-none font-extrabold tracking-[-0.04em]">{c.name.toLowerCase()}</h2>
                    <div className="mt-6 grid grid-cols-2 gap-x-3 gap-y-7 sm:gap-6 lg:grid-cols-4">
                        {c.products.map((p) => (
                            <ProductCard key={p.id} product={p} />
                        ))}
                    </div>
                </section>
            ))}
        </SiteLayout>
    );
}
