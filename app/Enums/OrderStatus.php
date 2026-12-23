<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';       // menunggu pembayaran
    case Paid = 'paid';             // lunas, masuk antrean barista
    case Processing = 'processing';
    case Ready = 'ready';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu bayar',
            self::Paid => 'Diterima',
            self::Processing => 'Diproses',
            self::Ready => 'Siap',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    /** Status yang dihitung sebagai penjualan di laporan. */
    public static function sold(): array
    {
        return [self::Paid, self::Processing, self::Ready, self::Completed];
    }
}
