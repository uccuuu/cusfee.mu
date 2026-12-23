<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Menu')->columns(2)->schema([
                    TextInput::make('name')->label('Nama')->required()->maxLength(60)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' && $set('slug', Str::slug((string) $state))),
                    TextInput::make('slug')->required()->maxLength(80)->alphaDash()->unique(ignoreRecord: true),
                    Select::make('category_id')->label('Kategori')->relationship('category', 'name')->required()->preload(),
                    TextInput::make('price')->label('Harga')->required()->numeric()->integer()->minValue(0)->maxValue(10_000_000)->prefix('Rp'),
                    Textarea::make('description')->label('Deskripsi')->maxLength(300)->rows(2)->columnSpanFull(),
                    TextInput::make('barista_note')->label('Catatan barista')->maxLength(20)
                        ->placeholder('wajib coba!')->helperText('Maks 20 karakter. Isi hanya di beberapa menu pilihan.'),
                    TextInput::make('sort_order')->label('Urutan')->numeric()->integer()->minValue(0)->default(0),
                    Toggle::make('is_available')->label('Tersedia')->default(true)->helperText('Matikan saat menu habis.'),
                ]),
                Section::make('Opsi & foto')->columns(2)->schema([
                    Select::make('optionGroups')->label('Grup opsi')->relationship('optionGroups', 'name')
                        ->multiple()->preload()->columnSpanFull()
                        ->helperText('Misalnya Ukuran, Suhu, Gula, Tambahan.'),
                    FileUpload::make('image')->label('Foto')->image()->disk('public')->directory('products')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(4096)->columnSpanFull(),
                ]),
            ]);
    }
}
