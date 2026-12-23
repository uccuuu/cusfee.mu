<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Jenis foto per kategori: menentukan tutorial foto saat admin upload. */
enum PhotoType: string implements HasLabel
{
    case Drink = 'drink';
    case Food = 'food';

    public function getLabel(): string
    {
        return $this === self::Drink ? 'Minuman' : 'Makanan';
    }
}
