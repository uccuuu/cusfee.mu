<?php

namespace App\Filament\Resources\OptionGroups\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OptionGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->label('Grup')->searchable()->weight('bold'),
                TextColumn::make('options.name')->label('Opsi')->badge(),
                TextColumn::make('type')->label('Pilihan')->formatStateUsing(fn (string $state) => $state === 'single' ? 'Pilih satu' : 'Banyak'),
                IconColumn::make('is_required')->label('Wajib')->boolean(),
                TextColumn::make('products_count')->label('Dipakai')->counts('products'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
