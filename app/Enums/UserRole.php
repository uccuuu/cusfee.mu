<?php

namespace App\Enums;

enum UserRole: string
{
    /** Kasir/barista: kelola pesanan, menu, stok tersedia/habis, meja & QR. */
    case Admin = 'admin';

    /** Pemilik: semua akses admin + dashboard, laporan, akun staf, pengaturan toko. */
    case Owner = 'owner';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Owner => 'Owner',
        };
    }
}
