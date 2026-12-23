<?php

namespace App\Filament\Resources\OptionGroups\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OptionGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama grup')->required()->maxLength(40)->placeholder('Ukuran'),
                Select::make('type')->label('Pilihan')->required()->default('single')
                    ->options(['single' => 'Pilih satu', 'multiple' => 'Boleh lebih dari satu']),
                Toggle::make('is_required')->label('Wajib dipilih'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->integer()->minValue(0)->default(0),
                Repeater::make('options')->label('Opsi')->relationship()->orderColumn('sort_order')
                    ->columns(2)->columnSpanFull()->minItems(1)->defaultItems(1)
                    ->schema([
                        TextInput::make('name')->label('Nama')->required()->maxLength(40),
                        TextInput::make('extra_price')->label('Tambahan harga')->numeric()->integer()->minValue(0)->default(0)->prefix('Rp'),
                    ]),
            ]);
    }
}
