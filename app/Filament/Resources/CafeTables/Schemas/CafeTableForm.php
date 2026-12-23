<?php

namespace App\Filament\Resources\CafeTables\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CafeTableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('label')->label('Teks kecil di kartu')->required()->default('Meja')
                    ->options(['Meja' => 'Meja', 'Spot' => 'Spot', 'Ambil di' => 'Ambil di'])
                    ->disabled(fn ($record) => $record?->isGeneral()),
                TextInput::make('name')->label('Nama / nomor')->required()->maxLength(12)->placeholder('05 atau Bar 1')
                    ->helperText('Teks besar di bawah QR.'),
                TextInput::make('area')->label('Area')->maxLength(30)->placeholder('Indoor'),
                TextInput::make('capacity')->label('Kapasitas')->numeric()->integer()->minValue(1)->maxValue(50),
                Toggle::make('is_active')->label('Aktif')->default(true)
                    ->helperText('QR meja nonaktif tidak bisa dipakai memesan.'),
            ]);
    }
}
