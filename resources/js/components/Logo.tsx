type LogoProps = {
    /** Tinggi huruf "cusfee" dalam px. Seluruh logo ikut berskala. */
    size?: number;
    className?: string;
};

/**
 * Logo cusfee.mu (konsep 05 · stiker tebal).
 *
 * Kata "cusfee" tebal dan rapat, dengan badge "mu" miring 18° yang menempel
 * di kanan bawah huruf "e". Titiknya berupa bulatan kecil di tepi badge.
 * Semua ukuran memakai em supaya proporsinya sama di navbar, kartu QR, maupun hero.
 */
export default function Logo({ size = 40, className = '' }: LogoProps) {
    return (
        <span
            role="img"
            aria-label="cusfee.mu"
            className={`relative inline-flex items-end font-display font-extrabold text-espresso ${className}`}
            style={{ fontSize: size, lineHeight: 1, letterSpacing: '-0.04em', paddingRight: '0.62em' }}
        >
            <span aria-hidden="true">cusfee</span>
            <span
                aria-hidden="true"
                className="absolute rounded-full border-espresso bg-accent font-mono font-bold text-oat"
                style={{
                    right: 0,
                    bottom: '-0.08em',
                    fontSize: '0.4em',
                    lineHeight: 1,
                    letterSpacing: '-0.04em',
                    padding: '0.03em 0.53em 0.1em',
                    borderWidth: '0.066em',
                    transform: 'rotate(18deg)',
                }}
            >
                <span
                    className="absolute rounded-full bg-oat"
                    style={{ left: '0.2em', bottom: '0.27em', width: '0.2em', height: '0.2em' }}
                />
                mu
            </span>
        </span>
    );
}
