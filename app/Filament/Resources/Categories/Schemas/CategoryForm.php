<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Enums\PhotoType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama')->required()->maxLength(40)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' && $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->required()->maxLength(60)->alphaDash()->unique(ignoreRecord: true),
                Select::make('photo_type')->label('Jenis foto')->options(PhotoType::class)->default(PhotoType::Drink)->required()
                    ->helperText('Menentukan tutorial foto yang muncul saat upload foto menu.'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->integer()->minValue(0)->default(0),
                Toggle::make('is_active')->label('Tampil di menu')->default(true),
            ]);
    }
}
