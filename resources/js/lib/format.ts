/** 25000 → "25K", 27500 → "27,5K" (gaya label kasir). */
export const rupiahShort = (n: number) => `${(n / 1000).toLocaleString('id-ID', { maximumFractionDigits: 1 })}K`;

/** 47000 → "Rp47.000" (untuk struk dan total). */
export const rupiah = (n: number) => `Rp${n.toLocaleString('id-ID')}`;

export const mapsUrl = (q: string) => `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(q)}`;
