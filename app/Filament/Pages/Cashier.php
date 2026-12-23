<?php

namespace App\Filament\Pages;

use App\Actions\PlaceOrder;
use App\Enums\OrderStatus;
use App\Models\Product;
use BackedEnum;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\ValidationException;

/** Mode kasir: catat pesanan takeaway yang dibayar langsung di kasir. */
class Cashier extends Page
{
    protected string $view = 'filament.pages.cashier';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?int $navigationSort = 0;

    protected static ?string $title = 'Kasir';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Repeater::make('items')->label('Pesanan')->required()->minItems(1)->defaultItems(1)->columns(3)
                    ->addActionLabel('Tambah menu')
                    ->schema([
                        Select::make('product_id')->label('Menu')->required()->searchable()->columnSpan(2)
                            ->options(fn () => Product::where('is_available', true)->orderBy('name')->pluck('name', 'id'))
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state) {
                                // Isi otomatis opsi pertama dari grup wajib.
                                $p = Product::with('optionGroups.options')->find($state);
                                $set('option_ids', $p?->optionGroups->where('is_required', true)->map(fn ($g) => (string) $g->options->first()?->id)->filter()->values()->all() ?? []);
                            }),
                        TextInput::make('quantity')->label('Jumlah')->numeric()->integer()->minValue(1)->maxValue(20)->default(1)->required(),
                        CheckboxList::make('option_ids')->label('Opsi')->columnSpanFull()->columns(3)
                            ->visible(fn (Get $get) => filled($get('product_id')))
                            ->options(fn (Get $get) => Product::with('optionGroups.options')->find($get('product_id'))?->optionGroups
                                ->flatMap(fn ($g) => $g->options->mapWithKeys(fn ($o) => [$o->id => "{$g->name}: {$o->name}".($o->extra_price ? ' (+'.number_format($o->extra_price / 1000, 0).'K)' : '')]))
                                ->all() ?? []),
                        TextInput::make('notes')->label('Catatan')->maxLength(120)->columnSpanFull(),
                    ]),
                TextInput::make('customer_name')->label('Nama panggilan')->required()->maxLength(40),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        try {
            $order = (new PlaceOrder)(array_values($data['items']), null, 'cashier', [
                'customer_name' => $data['customer_name'],
                'status' => OrderStatus::Paid, // dibayar langsung di kasir
                'paid_at' => now(),
            ]);
        } catch (ValidationException $e) {
            Notification::make()->title(collect($e->errors())->flatten()->first())->danger()->send();

            return;
        }

        Notification::make()
            ->title("Antrean {$order->queue_number} · Rp".number_format($order->total, 0, ',', '.'))
            ->body('Pesanan masuk ke papan barista.')
            ->success()->send();
        $this->form->fill();
    }
}
