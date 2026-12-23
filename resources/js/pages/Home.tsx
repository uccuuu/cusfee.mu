import { Head, Link } from '@inertiajs/react';
import ProductCard from '@/components/ProductCard';
import SiteLayout from '@/layouts/SiteLayout';
import { mapsUrl, rupiah } from '@/lib/format';
import type { Product, Shop } from '@/types';

type Props = { shop: Shop; featured: Product[] };

export default function Home({ shop, featured }: Props) {
    const district = shop.address.split(',')[0];

    return (
        <SiteLayout shop={shop}>
            <Head title={`Kedai kopi di ${district}`}>
                <meta name="description" content={`${shop.shop_name}: kedai kopi di ${shop.address}. Pesan dari meja lewat QR, bayar dari HP.`} />
            </Head>

            {/* 1 · Hero: satu layar penuh. */}
            <section className="wrap grid min-h-[calc(100svh-4rem)] items-center gap-12 py-10 lg:grid-cols-[1.3fr_0.7fr]">
                <div data-enter className="flex flex-col items-start gap-6">
                    <p className="font-mono text-[13px] tracking-wide text-mocha uppercase">
                        {district} · <span data-assumed>buka {shop.opening_hours}</span>
                    </p>
                    <h1 className="font-display text-[clamp(2.5rem,6vw,4.6rem)] leading-[0.95] font-extrabold tracking-[-0.045em]">
                        kedai kopi di {district.toLowerCase()}, pesan langsung dari meja.
                    </h1>
                    <p className="max-w-[34rem] text-[17px] leading-relaxed text-mocha">
                        Duduk, scan QR di mejamu, pilih menu, bayar dari HP. Barista mengantar pesanan ke meja.
                    </p>
                    <div className="flex flex-wrap gap-3">
                        <Link href="/menu" className="btn btn-solid">
                            Lihat menu
                        </Link>
                        <a href={mapsUrl(`${shop.shop_name} ${shop.address}`)} target="_blank" rel="noopener" className="btn btn-ghost">
                            Petunjuk arah
                        </a>
                    </div>
                </div>

                {/* Struk favorit: harga sungguhan dari menu. */}
                <div data-enter className="mx-auto w-full max-w-[380px]">
                    <div className="receipt bg-white px-7 pt-7 font-mono text-[14px] text-espresso shadow-[0_24px_60px_-28px_rgba(31,26,23,0.35)]">
                        <p className="text-center text-[17px] font-bold">{shop.shop_name}</p>
                        <p className="text-center text-[12px] text-mocha">menu favorit minggu ini</p>
                        <div className="my-4 border-t border-dashed border-espresso" />
                        <ul className="flex flex-col gap-2.5">
                            {featured.map((p) => (
                                <li key={p.id} className="flex justify-between gap-4">
                                    <span>1x {p.name}</span>
                                    <span>{rupiah(p.price).replace('Rp', '')}</span>
                                </li>
                            ))}
                        </ul>
                        <div className="my-4 border-t border-dashed border-espresso" />
                        <p className="text-center text-[12px] text-mocha">scan QR di meja · bayar dari HP</p>
                    </div>
                </div>
            </section>

            {/* 2 · Kunjungi: alamat, jam, cara pesan. */}
            <section id="kunjungi" className="scroll-mt-4 bg-latte">
                <div className="wrap grid min-h-[80svh] content-center gap-12 py-24 lg:grid-cols-2">
                    <div className="flex flex-col gap-5">
                        <h2 className="font-display text-[clamp(2.2rem,5vw,3.8rem)] leading-none font-extrabold tracking-[-0.04em]">
                            mampir ke {district.toLowerCase()}.
                        </h2>
                        <dl className="grid grid-cols-2 gap-6 text-[16px]">
                            <div>
                                <dt className="font-mono text-[12px] text-mocha uppercase">Alamat</dt>
                                <dd className="mt-1 font-semibold">{shop.address}</dd>
                            </div>
                            <div>
                                <dt className="font-mono text-[12px] text-mocha uppercase">Jam buka</dt>
                                <dd className="mt-1 font-semibold" data-assumed>
                                    Setiap hari, {shop.opening_hours}
                                </dd>
                            </div>
                        </dl>
                        <a href={mapsUrl(`${shop.shop_name} ${shop.address}`)} target="_blank" rel="noopener" className="btn btn-solid self-start">
                            Buka di Google Maps
                        </a>
                    </div>

                    <ol className="flex flex-col gap-4">
                        {[
                            ['Duduk di meja mana saja', 'Setiap meja punya kartu QR dengan nomornya sendiri.'],
                            ['Scan QR di mejamu', 'Menu terbuka di HP, tanpa unduh aplikasi dan tanpa daftar akun.'],
                            ['Pesan dan bayar dari HP', 'Pilih ukuran, gula, dan tambahan. Barista mengantar ke mejamu.'],
                        ].map(([title, body], i) => (
                            <li key={title} className="flex gap-5 rounded-[16px] bg-oat p-6">
                                <span className="font-mono text-[15px] font-bold text-accent">0{i + 1}</span>
                                <div>
                                    <h3 className="font-display text-[22px] leading-tight font-extrabold tracking-[-0.03em]">{title}</h3>
                                    <p className="mt-1 text-[16px] text-mocha">{body}</p>
                                </div>
                            </li>
                        ))}
                    </ol>
                </div>
            </section>

            {/* 3 · Menu favorit. */}
            <section className="wrap flex flex-col justify-center gap-10 py-28">
                <div className="flex flex-wrap items-end justify-between gap-4">
                    <h2 className="font-display text-[clamp(2.2rem,5vw,3.8rem)] leading-none font-extrabold tracking-[-0.04em]">menu yang paling sering dipesan.</h2>
                    <Link href="/menu" className="btn btn-ghost">
                        Lihat semua menu
                    </Link>
                </div>
                <div className="grid grid-cols-2 gap-x-3 gap-y-7 sm:gap-6 lg:grid-cols-4">
                    {featured.map((p) => (
                        <ProductCard key={p.id} product={p} />
                    ))}
                </div>
            </section>

            {/* 4 · Momen tipografi: nama dan alamat besar. */}
            <section className="wrap flex flex-col justify-center gap-4 pt-10 pb-4">
                <h2 className="font-display text-[clamp(3.4rem,15vw,13rem)] leading-[0.85] font-extrabold tracking-[-0.06em]">
                    {shop.shop_name}
                </h2>
                <p className="font-mono text-[15px] text-mocha">
                    {shop.address} · @{shop.instagram}
                </p>
            </section>
        </SiteLayout>
    );
}
