<?php

namespace App\Enums;

/** Jenis foto per kategori: menentukan tutorial foto saat admin upload. */
enum PhotoType: string
{
    case Drink = 'drink';
    case Food = 'food';

    public function label(): string
    {
        return $this === self::Drink ? 'Minuman' : 'Makanan';
    }
}
