<?php

namespace App\Filament\Resources\CafeTables\Tables;

use App\Models\CafeTable;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class CafeTablesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort(fn ($query) => $query->orderByRaw("type = 'general' desc")->orderBy('label')->orderBy('name'))
            ->columns([
                TextColumn::make('label')->label('Jenis')->badge()
                    ->color(fn (CafeTable $record) => $record->isGeneral() ? 'warning' : 'gray'),
                TextColumn::make('name')->label('Nama')->weight('bold')->searchable(),
                TextColumn::make('area')->label('Area')->placeholder('—'),
                TextColumn::make('capacity')->label('Kursi')->placeholder('—'),
                ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->headerActions([
                Action::make('printAll')->label('Cetak semua QR')->icon('heroicon-o-printer')
                    ->url(route('qr.print'), shouldOpenInNewTab: true),
            ])
            ->recordActions([
                Action::make('print')->label('Kartu QR')->icon('heroicon-o-qr-code')
                    ->url(fn (CafeTable $record) => route('qr.print', ['ids' => $record->id]), shouldOpenInNewTab: true),
                Action::make('regenerate')->label('Generate ulang')->icon('heroicon-o-arrow-path')->color('warning')
                    ->requiresConfirmation()
                    ->modalDescription('QR lama langsung tidak berlaku. Cetak ulang kartunya setelah ini.')
                    ->action(function (CafeTable $record) {
                        $record->update(['qr_token' => CafeTable::newToken()]);
                        Notification::make()->title('QR baru dibuat')->success()->send();
                    }),
                EditAction::make(),
                // QR umum hanya satu dan tidak bisa dihapus.
                DeleteAction::make()->hidden(fn (CafeTable $record) => $record->isGeneral()),
            ])
            ->toolbarActions([
                BulkAction::make('printSelected')->label('Cetak QR terpilih')->icon('heroicon-o-printer')
                    ->action(fn (Collection $records, $livewire) => $livewire->js(
                        'window.open('.json_encode(route('qr.print', ['ids' => $records->pluck('id')->join(',')])).", '_blank')"
                    )),
            ]);
    }
}
