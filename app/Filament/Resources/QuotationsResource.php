<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuotationsResource\Pages;
use App\Filament\Resources\QuotationsResource\RelationManagers;
use App\Models\quotations;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Mask;
use Filament\Notifications\Notification;

class QuotationsResource extends Resource
{
    protected static ?string $model = quotations::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';

    protected static ?string $navigationGroup = 'Quotations';



      public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) quotations::count();
        }

          return (string) quotations::where('business_id', $user->business_id)->count();
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make([
                    Forms\Components\Select::make('product_id')
                    ->searchable()
                    ->prefixIcon('heroicon-o-magnifying-glass')
                    ->label(false)
                    ->getSearchResultsUsing(function (?string $search = null){
                        $search = $search ?? '';
                        return Product::where('business_id', auth()->user()->business_id)
                        ->when($search !== '', function($query) use ($search){
                            $query->where('product_name','like',"%$search%")
                            ->orWhere('code','like',"%$search%");
                        })
                         ->limit(20)
                    ->get()
                    ->mapWithKeys(fn($product) => [
                        $product->id => "{$product->product_name} | {$product->code}",
                    ])
                    ->toArray(); 
                    })->afterStateUpdated(function ($state, callable $get, callable $set){
                        if(!$state) return;
                        $product = Product::find($state);
                        if(!$product) return;
                        $items = $get('items') ?? [];
                        if(collect($items)->pluck('product_id')->contains($product->id)){
                            Notification::make()
                            ->title('This product is already added!')
                            ->danger()
                            ->send();
                            $set('product_id', null);
                            return;
                        }
                        $finalPrice = $product->price + ($product->price * $product->tax / 100);
                        $quantity = 1;
                        $discount = 0;
                        $items[] = [
                               'product_id' => $product->id,
                               'product_name' => $product->product_name,
                               'price' => $product->price,
                               'quantity' => $quantity,
                               'stock' => $product->quantity,
                               'discount' => $discount,
                               'tax' => $product->tax,
                                 'final_price'  => $finalPrice,
                                 'subtotal'     => round(($finalPrice * $quantity) - $discount, 2),
                        ];
                        $set('items', $items);
                        $set('product_id', null);

                    })
                    ->reactive(),
                   
                ])->columnSpan(6),


                 Forms\Components\Card::make([
                Forms\Components\TextInput::make('reference')
                ->label('Reference')
                ->placeholder('QT')
                ->disabled()              
                ->dehydrated(false)       
                ->default(fn () => static::generateReference()),

                Forms\Components\Select::make('customer_id')
                ->label('Customer')
                ->relationship('customer', 'name')
                ->preload()
                // ->searchable()
                ->required(),
                Forms\Components\DatePicker::make('date')
                ->label('Date')
                ->default(now())
                ->date()
                ->required(),

                Forms\Components\Repeater::make('items')
                ->label('Products')
                ->default([])
                ->relationship('quotationitems')
                ->minItems(0)
                ->dehydrated()
                ->disableItemCreation()
                ->hidden(fn($get) => empty($get('items')))
                ->schema([
                    Forms\Components\TextInput::make('product_name')
                    ->label('Product')
                    ->readonly()
                    ->dehydrated(),

                    Forms\Components\TextInput::make('stock')
                    ->label('Stock')
                    ->readonly()
                    ->dehydrated(),
                    Forms\Components\Hidden::make('product_id')
                           ->dehydrated() // ye zaruri hai
                           ->required(),

                           Forms\Components\TextInput::make('final_price')
                           ->label('Net Unit Price')
                           ->numeric()
                           ->reactive()
                           ->live(onBlur: true)
                           ->dehydrated()
                           ->prefix(fn() => match (auth()->user()?->business?->currency ?? 'INR') {
                            'INR' => '₹',
                            'USD' => '$',
                            })
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            $subtotal =
                                ((float) ($state ?? 0) * (float) ($get('quantity') ?? 1))
                                - (float) ($get('discount') ?? 0);

                            $set('subtotal', round($subtotal, 2));
                        }),

                           Forms\Components\TextInput::make('quantity')
                           ->label('Quantity')
                           ->numeric()
                           ->default(1)
                           ->minValue(1)
                           ->reactive()
                           ->live(onBlur: true)
                           ->dehydrated()
                           ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            $subtotal =
                                ((float) ($get('final_price') ?? 0) * (float) ($state ?? 1))
                                - (float) ($get('discount') ?? 0);

                            $set('subtotal', round($subtotal, 2));
                        }),

                           Forms\Components\TextInput::make('discount')
                           ->label('Discount')
                           ->numeric()
                           ->default(0)
                            ->step(0.01)
                           ->reactive()
                           ->dehydrated()
                           ->readonly()
                           ->prefix(fn() => match(auth()->user()?->business?->currency ?? 'INR'){
                            'INR' => '₹',
                            'USD' => '$',
                           }),

                           Forms\Components\TextInput::make('tax')
                           ->label('Tax')
                            ->prefix(fn() => match (auth()->user()?->business?->currency ?? 'INR') {
                            'INR' => '₹',
                            'USD' => '$',
                            }) 
                           ->numeric()
                            ->step(0.01)
                           ->reactive()
                           ->dehydrated()
                           ->readonly(),
                            Forms\Components\TextInput::make('subtotal')
                            ->label('Sub Total')
                            ->step(0.01)
                            ->prefix(fn() => match(auth()->user()?->business?->currency ?? 'INR'){
                                'INR' => '₹',
                                'USD' => '$',
                            })
                            ->readonly()
                            ->reactive()
                            ->dehydrated()->afterStateHydrated(function ($state, $set, $get) {
                                // Agar database me value hai to use kare, warna calculate kare
                                if ($state === null) {
                                    $subtotal = (($get('final_price') ?? 0) * ($get('quantity') ?? 1)) - ($get('discount') ?? 0);
                                    $set('subtotal', round($subtotal, 2));
                                }
                            }),

                       ])
                 ->columns(7)
                ->columnSpan(6),
            ])
                 ->columns(3)
                 ->columnSpan(6),
                 Forms\Components\Section::make('Summary')
->schema([
    Forms\Components\ViewField::make('grand_total_html')
    ->view('quotation-items-table')
    ->viewData(function ($get, callable $set) {
        $items = $get('items') ?? [];
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal +=
            ((float)($item['final_price'] ?? 0) * (float)($item['quantity'] ?? 1))
            - (float)($item['discount'] ?? 0);
        }

        $taxPercent = (float)($get('tax') ?? 0);
        $discountPercent = (float)($get('discount') ?? 0);
        $shipping = (float)($get('shipping') ?? 0);

        $taxAmount = ($subtotal * $taxPercent) / 100;
        $discountAmount = ($subtotal * $discountPercent) / 100;
        $grandTotal = $subtotal + $taxAmount + $shipping - $discountAmount;

        $set('subtotal', $subtotal);
        $set('grand_total', $grandTotal);
        return [
            'subtotal' => number_format($subtotal, 2),
            'taxPercent' => $taxPercent,
            'taxAmount' => number_format($taxAmount, 2),
            'discountPercent' => $discountPercent,
            'discountAmount' => number_format($discountAmount, 2),
            'shipping' => number_format($shipping, 2),
            'grandTotal' => number_format($grandTotal, 2),
        ];
    })
    ->reactive(),

    Forms\Components\Grid::make(3)
    ->schema([
        Forms\Components\TextInput::make('tax')
        ->label('Tax (%)')
        ->numeric()
        ->default(0)
        ->reactive()
        ->live(onBlur: true),

        Forms\Components\TextInput::make('discount')
        ->label('Discount (%)')
        ->numeric()
        ->default(0)
        ->reactive()
        ->live(onBlur: true),

        Forms\Components\TextInput::make('shipping')
        ->label('Shipping')
        ->numeric()
        ->default(0)
        ->reactive()
        ->live(onBlur: true),
    ]),

    Forms\Components\Hidden::make('subtotal')->reactive(),
    Forms\Components\Hidden::make('grand_total')->reactive(),

    Forms\Components\Select::make('status')
    ->label('Status')
    ->options([
        'Pending' => 'Pending',
        'Sent' => 'Sent',
    ])
    ->searchable()
    ->default('Pending')
    ->required(),

    Forms\Components\Textarea::make('note')
    ->label('Note (If Needed)')
    ->rows(3)
    ->columnSpanFull(),
     Forms\Components\Select::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->preload()
                ->required()
                ->visible(fn () => auth()->user()->hasRole('Super Admin')), 
])
->columns(3)
->columnSpan(6),
            ]);
    }

    protected static function generateReference(): string
{
    $lastRecord = static::getModel()::orderBy('id', 'desc')->first();

    $lastNumber = 0;
    if ($lastRecord && preg_match('/QT-(\d+)/', $lastRecord->reference, $matches)) {
        $lastNumber = (int) $matches[1];
    }

    return 'QT-' . str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
}


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                ->date('d-M-Y')
                ->sortable(),
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('grand_total')
                ->label('Total Amount')->money(auth()->user()?->business?->currency ?? 'INV'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->visible(fn () => auth()->user()->hasRole('Super Admin')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                ->visible(fn () => auth()->user()?->can('Quotation.delete')),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

     public static function getEloquentQuery(): Builder
    {
        $query =  parent::getEloquentQuery();

        if(auth()->user()->hasRole('Super Admin')){
            return $query;
        }
       return $query->where('business_id', auth()->user()->business_id);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotations::route('/'),
            'create' => Pages\CreateQuotations::route('/create'),
            'edit' => Pages\EditQuotations::route('/{record}/edit'),
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('Quotation.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('Quotation.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('Quotation.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('Quotation.create');
    }
}
