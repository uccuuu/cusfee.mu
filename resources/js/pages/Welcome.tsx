import { Head } from '@inertiajs/react';
import Logo from '@/components/Logo';

/**
 * Halaman sementara untuk mode profil.
 * Landing page lengkap (hero animasi, best seller, cerita kedai, galeri)
 * dikerjakan di fase 1.
 */
export default function Welcome() {
    return (
        <>
            <Head title="Seduh dulu" />

            <main className="flex min-h-svh flex-col items-center justify-center gap-10 px-6 py-16 text-center">
                <Logo size={72} />

                <div className="flex max-w-xl flex-col items-center gap-4">
                    <h1 className="font-display text-4xl font-extrabold tracking-tight sm:text-6xl">
                        lagi diseduh pelan-pelan.
                    </h1>
                    <p className="text-base leading-relaxed text-mocha sm:text-lg">
                        Web coffee shop dengan pesan lewat QR meja, struk digital, dan dashboard owner yang hidup.
                    </p>
                </div>

                <p className="font-mono text-xs tracking-widest text-mocha uppercase">
                    fondasi · laravel · inertia · react · filament
                </p>

                <p className="-rotate-3 font-hand text-2xl text-accent">kata barista: sabar, enak itu butuh waktu.</p>
            </main>
        </>
    );
}
