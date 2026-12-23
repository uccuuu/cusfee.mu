<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('photo_type')->label('Jenis foto')->badge(),
                TextColumn::make('products_count')->label('Menu')->counts('products'),
                ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->recordActions([
                EditAction::make(),
                // Kategori yang masih punya menu tidak bisa dihapus (FK restrict).
                DeleteAction::make()->hidden(fn (Category $record) => $record->products()->exists()),
            ]);
    }
}
