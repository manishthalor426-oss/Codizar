<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PurchasesResource\Pages;
use App\Filament\Resources\PurchasesResource\RelationManagers;
use App\Models\Purchases;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use App\Exports\PurchaseExport;
use Maatwebsite\Excel\Facades\Excel;

class PurchasesResource extends Resource
{
    protected static ?string $model = Purchases::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Purchases';

     public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) Purchases::count();
        }

          return (string) Purchases::where('business_id', $user->business_id)->count();
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make([
                    Forms\Components\Select::make('business_id')
                    ->relationship('business', 'name')
                    ->label(false)
                    ->reactive()
                    ->prefixIcon('heroicon-o-briefcase')
                    ->placeholder('Select business......')
                    ->visible(fn () => auth()->user()->hasRole('Super Admin'))
                    ->afterStateUpdated(function (callable $set){
                        $set('product_id', null);
                        $set('supplier_id', null);
                        $set('items', []);
                    }),
                    Forms\Components\Select::make('product_id')
                    ->searchable()
                    ->label(false)
                    ->prefixIcon('heroicon-o-magnifying-glass')
                    ->getSearchResultsUsing(function (?string $search = null, callable $get){
                        $search = $search ?? '';
                        return Product::query() 
                        ->when(auth()->user()->hasRole('Super Admin'), function($q) use ($get){
                            if($get('business_id')){
                                $q->where('business_id', $get('business_id'));
                            }
                        })
                        ->when(!auth()->user()->hasRole('Super Admin'), function($q){
                           $q->where('business_id', auth()->user()->business_id);
                        })
                        ->when($search !== '', function($query) use ($search){
                            $query->where('product_name', 'like', "%$search%")
                            ->orWhere('code', 'like', "%$search%");
                        })
                        ->limit(20)
                        ->get()
                        ->mapWithKeys(fn($product) => [$product->id => "{$product->product_name} | {$product->code}",])->toArray();
                    })->afterStateUpdated(function($state, callable $get, callable $set){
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
                        $finalPrice = $product->cost + ($product->cost * $product->tax / 100);
                        $tax = ($product->cost * $product->tax / 100);
                        $discount = 0;
                        $quantity = 1;
                        $subtotal = $finalPrice  * $quantity - $discount;

                        $items[] = 
                        [
                           'product_id' =>   $product->id,
                           'product_name' => $product->product_name . ' | ' . $product->code,
                           'cost_price' =>   $product->cost,
                           'code'        =>  $product->code,
                           'quantity' =>     $quantity,
                           'stock' =>        $product->quantity,
                           'discount' =>     $discount,
                           'tax' =>          $tax,
                           'unit_price'  =>  $finalPrice,
                           'subtotal'     => $subtotal,
                        ];
                        $set('items', $items);
                        $set('product_id', null);
                    })
                    ->reactive(),
                ])->columnSpan(6),



                 Forms\Components\Card::make([
                Forms\Components\TextInput::make('reference')
                ->label('Reference')
                ->placeholder('PR')
                ->disabled()              
                ->dehydrated(),       

                Forms\Components\Select::make('supplier_id')
                ->label('Supplier')
                ->relationship('supplier', 'name', function($query, callable $get){
                    if(auth()->user()->hasRole('Super Admin')){
                        if($get('business_id')){
                            $query->where('business_id', $get('business_id'));
                        }                    
                    }else{
                    $query->where('business_id', auth()->user()->business_id);
                    }
                })
                ->preload()
                ->required(),
                Forms\Components\DatePicker::make('purchase_date')
                ->label('Date')
                ->default(now())
                ->date()
                ->required(),

                Forms\Components\Repeater::make('items')
                ->label('Products')
                ->default([])
                ->relationship('purchaseitems')
                ->minItems(0)
                ->dehydrated()
                ->disableItemCreation()
                ->hidden(fn($get) => empty($get('items')))
                ->schema([
                    Forms\Components\TextInput::make('product_name')
                    ->label('Product')
                    ->readonly()
                    ->dehydrated()
                     ->afterStateHydrated(function ($component, $state, $record) {
                            if ($record?->product_id) {
                                $product = Product::find($record->product_id);
                                $component->state($product?->product_name );
                            }
                        }),
                    Forms\Components\Hidden::make('product_id')
                           ->dehydrated() 
                           ->required(),
                            Forms\Components\Hidden::make('code')
                           ->dehydrated() 
                           ->required(),

                            Forms\Components\TextInput::make('unit_price')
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
                              
                               Forms\Components\TextInput::make('stock')
                            ->label('Stock')
                            ->readOnly()
                            ->dehydrated(false)
                            ->afterStateHydrated(function (callable $set, callable $get) {
                                $productId = $get('product_id');
                                // if (! $productId) return;

                                $product = Product::find($productId);
                               
                                $set('stock', $product->quantity);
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
                                ((float) ($get('unit_price') ?? 0) * (float) ($state ?? 1))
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
                                    $subtotal = (($get('unit_price') ?? 0) * ($get('quantity') ?? 1)) - ($get('discount') ?? 0);
                                    $set('subtotal', round($subtotal, 2));
                                }
                            }),

                       ])
                 ->columns(7)
                ->columnSpan(3),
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
                ((float) ($item['unit_price'] ?? 0)
                * (float) ($item['quantity'] ?? 1))
                - (float) ($item['discount'] ?? 0);
        }

        $taxPercent      = (float) ($get('tax') ?? 0);        // Order tax %
        $discountPercent = (float) ($get('discount') ?? 0);   // Order discount %
        $shipping        = (float) ($get('shipping') ?? 0);

    
        $discountAmount = round(($subtotal * $discountPercent) / 100, 2);
        $afterDiscount  = $subtotal - $discountAmount;
        $taxAmount = round(($afterDiscount * $taxPercent) / 100, 2);
        $grandTotal = $afterDiscount + $taxAmount + $shipping;

        
        $set('subtotal', $subtotal);
        $set('grand_total', $grandTotal);

        return [
            // 'subtotal'        => number_format($subtotal, 2),
            'discountPercent' => $discountPercent,
            'discountAmount'  => number_format($discountAmount, 2),
            'taxPercent'      => $taxPercent,
            'taxAmount'       => number_format($taxAmount, 2),
            'shipping'        => number_format($shipping, 2),
            'grandTotal'      => number_format($grandTotal, 2),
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
        'pending' => 'Pending',
        'ordered' => 'Ordered',
        'completed' => 'Completed',
    ])
    // ->default('Pending')
    ->required(),
    Forms\Components\Select::make('purchase_methode')
    ->label('Payment Method')
    ->options([
        'Cash' => 'Cash',
        'Credit Card' => 'Credit Card',
        'Bank Transfer' => 'Bank Transfer',
        'Cheque' => 'Cheque',
        'Other' => 'Other',
    ])
    ->required()
    ->reactive()
    ->disabled(fn ($record) => $record !== null),
    Forms\Components\TextInput::make('paid_amount')
    ->label('Amount Received')
    ->numeric()
    ->reactive()
    ->live(onBlur: true)
    ->default(0)
    ->maxValue(fn(callable $get) => (float) ($get('grand_total') ?? 0))
    ->disabled(fn ($record) => $record !== null),

    Forms\Components\Textarea::make('note')
    ->label('Note (If Needed)')
    ->rows(3)
    ->columnSpanFull(),
])
->columns(3)
->columnSpan(6),
            ]);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 Tables\Columns\TextColumn::make('purchase_date')->date('d-m-Y')->sortable(),

                 Tables\Columns\TextColumn::make('reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('supplier.name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('grand_total')->money(auth()->user()?->business?->currency ?? 'INR')->label('Total Amount'),
                Tables\Columns\TextColumn::make('paid_amount')->money(auth()->user()?->business?->currency ?? 'INR'),
                Tables\Columns\TextColumn::make('due_amount')->money(auth()->user()?->business?->currency ?? 'INR'),
                Tables\Columns\TextColumn::make('payment_status')->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->visible(fn () => auth()->user()->hasRole('Super Admin')),
            ])
             ->headerActions([
                Tables\Actions\Action::make('exportExcel')
                    ->label('Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(
                            new PurchaseExport,
                            'purchase-report.xlsx'
                        );
                    }),
                    Tables\Actions\Action::make('print')
                    ->label('Print')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->action(function(){
                        return redirect()->to(route('purchase.print'));
                    }),

            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('view')
    ->label('View')
    ->icon('heroicon-o-eye')
    ->color('info')
    ->url(fn ($record) => route(
        'filament.admin.resources.purchases.view',
        $record
    ))
    ->openUrlInNewTab(),

                    Tables\Actions\Action::make('showpayments')
                    ->label('Show Payments')
                    ->icon('heroicon-o-banknotes')
                    ->color('info')
                    ->action(fn ($record) => redirect(
        route('filament.admin.resources.pyment-shows.index', [
            'purchase_id' => $record->id, 
        ])
    )),
    Tables\Actions\EditAction::make(),

   Action::make('addPayment')
    ->label('Add Payment')
    ->icon('heroicon-o-banknotes')
    ->color('success')
    ->visible(fn ($record) => $record->due_amount > 0)

    ->form([
        Forms\Components\Card::make([
        TextInput::make('reference')
            ->label('Reference')
            ->default(fn ($record) => $record->reference)
            ->disabled()
            ->columnSpan(2),

        DatePicker::make('payment_date')
            ->label('Date')
            ->default(now())
            ->required()
            ->columnSpan(2),

        TextInput::make('due_amount')
            ->label('Due Amount')
            ->default(fn ($record) => $record->due_amount)
            ->disabled()
            ->dehydrated(true)
            ->columnSpan(3),

        TextInput::make('amount')
            ->label('Amount')
            ->numeric()
            ->required()
            ->maxValue(fn ($record) => $record->due_amount)
            ->columnSpan(3)
            ->default(0),

        Select::make('method')
            ->label('Payment Method')
            ->options([
                'Cash' => 'Cash',
                'Credit Card' => 'Credit Card',
                'Bank Transfer' => 'Bank Transfer',
                'Cheque' => 'Cheque',
                'Other' => 'Other',
            ])
            ->required()
            ->columnSpan(4),

       Forms\Components\Textarea::make('note')
            ->label('Note')
            ->columnSpan(7),
             Forms\Components\Select::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->preload()
                ->required()
                ->visible(fn () => auth()->user()->hasRole('Super Admin')), 
    ])->columns(7)
    ])
       ->action(function ($record, array $data) {

    // 1️⃣ payment save
    $record->payments()->create([
        'reference'     => 'INV/' .$record->reference,
        'payment_date'  => $data['payment_date'],
        'due_amount'    => $record->due_amount,
        'amount'        => $data['amount'],
        'method'        => $data['method'],
        'note'          => $data['note'] ?? null,
    ]);

    // 2️⃣ old values
    $oldPaid = $record->paid_amount;
    $oldDue  = $record->due_amount;

    // 3️⃣ new values
    $receivedNow = $data['amount'];
    $newPaid = $oldPaid + $receivedNow;
    $newDue  = max($oldDue - $receivedNow, 0);

    // 4️⃣ payment status (NEW values se)
    if ($newDue == 0) {
        $paymentStatus = 'Paid';
    } elseif ($newPaid == 0) {
        $paymentStatus = 'Unpaid';
    } else {
        $paymentStatus = 'Partial';
    }

    $record->update([
        'paid_amount'    => $newPaid,
        'due_amount'     => $newDue,
        'payment_status' => $paymentStatus,
    ]);

    Notification::make()
        ->title('Payment added successfully')
        ->success()
        ->send();
}),


    Tables\Actions\DeleteAction::make(),
]),
])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()?->can('Purchase.delete')),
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
            'index' => Pages\ListPurchases::route('/'),
            'create' => Pages\CreatePurchases::route('/create'),
            'edit' => Pages\EditPurchases::route('/{record}/edit'),
            'view'   => Pages\ViewPurchase::route('/{record}/view'),
            
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('Purchase.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('Purchase.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('Purchase.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('Purchase.create');
    }
}
