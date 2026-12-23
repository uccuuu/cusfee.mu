# cusfee.mu

Web coffee shop dengan satu web, dua wajah: dibuka lewat tautan biasa menjadi **web profil**, dibuka lewat **scan QR meja** menjadi **mode pesan**. Dilengkapi panel admin untuk barista/kasir dan dashboard owner.

> Mau web coffee shop-mu sendiri? Hubungi kami.

## Tech stack

- Laravel 13 (PHP 8.3+), MySQL (SQLite untuk development)
- Inertia 3 + React 19 + TypeScript + Tailwind CSS 4 untuk halaman pelanggan
- Filament 5 untuk panel admin & owner

## Kode fitur

Setiap fitur punya kode, dan commit memakai kode tersebut, misalnya `feat(F02): ...`.

| Kode | Fitur | Status |
| --- | --- | --- |
| F00 | Setup project, design tokens, font, logo | ✅ |
| F01 | Struktur database & data contoh | ⏳ |
| F02 | Panel admin: kelola menu, kategori, opsi & add-on | ⏳ |
| F03 | Meja & spot, generate kartu QR | ⏳ |
| F04 | Web profil & katalog menu | ⏳ |
| F05 | Pemesanan lewat QR: keranjang, checkout, status pesanan | ⏳ |
| F06 | Papan pesanan real-time & mode kasir | ⏳ |
| F07 | Dashboard owner & laporan | ⏳ |
| F08 | Pipeline foto produk | ⏳ |
| F09 | Pembayaran online (Midtrans) | ⏳ |
| F10 | Landing page & animasi | ⏳ |
| F11 | Mode showcase | ⏳ |
| F12 | Dokumentasi & deploy | ⏳ |

## Menjalankan di lokal

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
npm install && npm run build
composer run dev
```

Panel admin: `http://localhost:8000/admin`.

## Lisensi

Hak cipta dilindungi. Lihat [LICENSE](LICENSE).
