import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';
import Logo from '@/components/Logo';
import { mapsUrl } from '@/lib/format';
import type { Shop } from '@/types';

/** Kerangka mode profil: navbar, footer, dan bar aksi bawah di HP. */
export default function SiteLayout({ shop, children }: { shop: Shop; children: ReactNode }) {
    const directions = mapsUrl(`${shop.shop_name} ${shop.address}`);

    return (
        <>
            <a href="#isi" className="sr-only z-50 rounded-full bg-espresso px-4 py-2 text-oat focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
                Lewati ke isi
            </a>
            <header className="wrap flex h-16 items-center justify-between">
                <Link href="/" aria-label={`${shop.shop_name}, beranda`} className="btn-step">
                    <Logo size={28} />
                </Link>
                <nav aria-label="Utama" className="flex items-center gap-1 text-[15px] font-medium">
                    <Link href="/menu" className="link-draw hidden rounded-full px-3 py-2.5 sm:inline-block">
                        Menu
                    </Link>
                    <a href="/#kunjungi" className="link-draw hidden rounded-full px-3 py-2.5 sm:inline-block">
                        Kunjungi
                    </a>
                    <a href={directions} target="_blank" rel="noopener" className="btn btn-ghost ml-2">
                        Petunjuk arah
                    </a>
                </nav>
            </header>

            <main id="isi">{children}</main>

            <footer className="mt-24 bg-espresso pb-28 text-oat sm:pb-0">
                <div className="wrap grid gap-10 py-14 sm:grid-cols-3">
                    <div>
                        <p className="font-display text-2xl font-extrabold tracking-[-0.04em]">{shop.shop_name}</p>
                        <p className="mt-2 text-[15px] text-crema">Kedai kopi dengan pesan lewat QR di meja.</p>
                    </div>
                    <div className="text-[15px] leading-relaxed">
                        <p className="font-mono text-[12px] text-crema uppercase">Alamat</p>
                        <p>{shop.address}</p>
                        <p className="mt-3 font-mono text-[12px] text-crema uppercase">Jam buka</p>
                        <p data-assumed>Setiap hari, {shop.opening_hours}</p>
                    </div>
                    <div className="text-[15px] leading-relaxed">
                        <p className="font-mono text-[12px] text-crema uppercase">Instagram</p>
                        <a href={`https://instagram.com/${shop.instagram}`} target="_blank" rel="noopener" className="link-draw">
                            @{shop.instagram}
                        </a>
                    </div>
                </div>
            </footer>

            {/* Bar aksi bawah di HP (place action bar). */}
            <div className="fixed inset-x-0 bottom-0 z-40 flex gap-2 border-t border-crema bg-oat/95 p-3 backdrop-blur sm:hidden">
                <Link href="/menu" className="btn btn-solid flex-1">
                    Lihat menu
                </Link>
                <a href={directions} target="_blank" rel="noopener" className="btn btn-ghost flex-1">
                    Petunjuk arah
                </a>
            </div>
        </>
    );
}
