<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalesReturnResource\Pages;
use App\Filament\Resources\SalesReturnResource\RelationManagers;
use App\Models\SalesReturn;
use App\Models\Salesitems;
use App\Models\Product;
use App\Models\Sales;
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
use App\Exports\SaleReturnExport;
use Maatwebsite\Excel\Facades\Excel;



class SalesReturnResource extends Resource
{
    protected static ?string $model = SalesReturn::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-uturn-left';

    protected static ?string $navigationGroup = 'Sales Return';

     public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) SalesReturn::count();
        }

          return (string) SalesReturn::where('business_id', $user->business_id)->count();
    }



   
     public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make([
                      Forms\Components\Select::make('business_id')
                ->label(false)
                ->placeholder('Select business....')
                ->relationship('business', 'name')
                ->preload()
                ->prefixIcon('heroicon-o-briefcase')
                ->required()
                ->afterStateUpdated(function (callable $set){
                    $set('salesitem_id', null);
                    $set('customer_id', null);
                    $set('sale_id', null);
                    $set('items', []);
                })
                ->visible(fn () => auth()->user()->hasRole('Super Admin'))
                ->columnSpanFull(), 
                 Forms\Components\Select::make('sale_id')
                 ->label(false)
                 ->placeholder('Type sale reference no......')
                 ->relationship('sale', 'reference', function($query, callable $get){
                    if(auth()->user()->hasRole('Super Admin')){
                        if($get('business_id')){
                            $query->where('business_id', $get('business_id'));
                        }
                    }else{
                    $query->where('business_id', auth()->user()->business_id); 

                    }
                 })
                 ->prefixIcon('heroicon-o-document-text')
                 ->searchable()
                 ->required()
                 ->reactive()
                 ->afterStateUpdated(function ($state, callable $get, callable $set){
                    if(!$state) return;

                    $sale = Sales::find($state);
                    if(!$sale) return;
                        $set('customer_id', $sale->customer_id);
                           $set('items', []); 
                            $set('salesitem_id', null);
                    
                 }),
                Forms\Components\Select::make('salesitem_id')
                ->label(false)
                ->placeholder('Product select......')
                ->prefixIcon('heroicon-o-magnifying-glass')
                ->preload()
                // ->searchable()
                 ->options(function(callable $get){
                    $saleid = $get('sale_id');
                    if(!$saleid) return [];

                    return Salesitems::where('sale_id', $saleid)
                    ->pluck('product_name', 'id')
                    ->toArray();
                 })
                ->afterStateUpdated(function($state, callable $get, callable $set){
                    if(! $state) return;

                    $product = Salesitems::find($state);
                    if(!$product) return;
                    $items = $get('items') ?? [];
                    if(collect($items)->pluck('salesitem_id')->contains($product->id)){
                        Notification::make()
                        ->title('This product is already added!')
                        ->danger()
                        ->send();
                        $set('salesitem_id', null);
                        return;
                    }
                    $quantity = 0;
                    $discount = 0;
                    $sub      = 0;
                    $stock = $product->quantity - $product->returned_quantity;
                     $items[] = 
                        [
                            'salesitem_id' => $product->id,
                           'product_id' =>   $product->product_id,
                           'product_name' => $product->product_name,
                           'cost_price' =>   $product->cost_price,
                           'code'        =>  $product->code,
                           'quantity' =>     $quantity,
                           'stock' =>        $stock,
                           'discount' =>     $discount,
                           'tax' =>          $product->tax,
                           'unit_price'  =>  $product->unit_price,
                           'subtotal'    =>   $sub,
                        ];
                        $set('items', $items);
                        $set('salesitem_id', null);
                })
                ->reactive(),
             ])->columns(2)
                ->columnSpan(6),


                 Forms\Components\Card::make([
                Forms\Components\TextInput::make('reference')
                ->label('Reference')
                ->placeholder('SLRN')
                ->disabled()              
                ->dehydrated(),       
                Forms\Components\Select::make('customer_id')
                ->label('Customer')
                ->relationship('customer', 'name')
                ->disabled()
                ->dehydrated()
                ->required(),
                Forms\Components\DatePicker::make('date')
                ->label('Date')
                ->default(now())
                ->date()
                ->required(),

                Forms\Components\Repeater::make('items')
                ->label(false)
                ->default([])
                ->relationship('salereturnitmes')
                ->minItems(0)
                ->dehydrated()
                ->disableItemCreation()
                ->hidden(fn($get) => empty($get('items')))
                ->schema([
                    Forms\Components\TextInput::make('product_name')
                    ->label('Product')
                    ->readonly()
                    ->reactive()
                    ->dehydrated(true),
                    Forms\Components\Hidden::make('product_id')
                    ->dehydrated() 
                           ->required(),
                            Forms\Components\Hidden::make('salesitem_id')
                    ->dehydrated() 
                           ->required(),
                           Forms\Components\Hidden::make('code')
                           ->dehydrated() 
                           ->required(),

                           Forms\Components\TextInput::make('unit_price')
                           ->label('Net Unit Price')
                           ->numeric()
                           ->readOnly()
                           ->reactive()
                           ->live(onBlur: true)
                           ->dehydrated()
                           ->prefix(fn() => match (auth()->user()?->business?->currency ?? 'INR') {
                            'INR' => '₹',
                            'USD' => '$',
                            })
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            $subtotal =
                                ((float) ($state ?? 0) * (float) ($get('quantity') ?? 0))
                                - (float) ($get('discount') ?? 0);

                            $set('subtotal', round($subtotal, 2));

                            
                        }),
                               Forms\Components\TextInput::make('stock')
                            ->label('Stock')
                            ->readOnly()
                            ->dehydrated(false)
                            ->afterStateHydrated(function(callable $set, callable $get){
                                $saleid = $get('salesitem_id');

                                $stock = Salesitems::find($saleid);

                                $set('stock', $stock->quantity - $stock->returned_quantity);
                            }),
                           Forms\Components\TextInput::make('quantity')
                           ->label('Quantity')
                           ->numeric()
                           ->minValue(1)
                           ->reactive()
                           ->live(onBlur: true)
                           ->dehydrated()
                          ->afterStateUpdated(function ($state, callable $get, callable $set) {

    $stock = (int) ($get('stock') ?? 0);

    if ($state > $stock) {

        Notification::make()
            ->title("Only {$stock} stock available! You entered {$state}.")
            ->danger()
            ->send();

        $set('quantity', 0);
        $set('subtotal', 0);
        return; 
    }

    $subtotal =
        ((float) ($get('unit_price') ?? 0) * (float) $state)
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
                           Forms\Components\Hidden::make('cost_price')
                           ->reactive()
                           ->dehydrated(),
                            Forms\Components\TextInput::make('subtotal')
                            ->label('Sub Total')
                            ->step(0.01)
                            ->default(0)
                            ->prefix(fn() => match(auth()->user()?->business?->currency ?? 'INR'){
                                'INR' => '₹',
                                'USD' => '$',
                            })
                            ->readonly()
                            ->reactive(),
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

        $taxPercent      = (float) ($get('order_tax') ?? 0);        // Order tax %
        $discountPercent = (float) ($get('order_discount') ?? 0);   // Order discount %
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
        Forms\Components\TextInput::make('order_tax')
        ->label('Tax (%)')
        ->numeric()
        ->default(0)
        ->reactive()
        ->live(onBlur: true),

        Forms\Components\TextInput::make('order_discount')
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
         'Shipped' => 'Shipped',
         'Completed' => 'Completed',
    ])
    // ->default('Pending')
    ->required(),
    Forms\Components\Select::make('sales_method')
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
    ->default(0)
    ->maxValue(fn(callable $get) => (float) ($get('grand_total') ?? 0))
    ->reactive()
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
                Tables\Columns\TextColumn::make('date')->date('d-m-Y'),
                Tables\Columns\TextColumn::make('reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('customer.name')->searchable()->sortable(),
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
                new SaleReturnExport,
                'sale-return-report.xlsx'
            );
        }),
         Tables\Actions\Action::make('print')
    ->label('Print')
    ->icon('heroicon-o-printer')
    ->color('primary')
    ->button()
    ->action(function () {
        return redirect()->to(route('saleReturn.print'));
    }),

])
        
            ->actions([
                  Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('pos_invoice')
                    ->label('Pos Invoice')
                    ->color('primary')
                    ->icon('heroicon-o-printer')
                    ->url(fn ($record) =>
                            SalesReturnResource::getUrl('invoice', ['record' => $record])
                        )
                    ->openUrlInNewTab(),
                    Tables\Actions\Action::make('showpayments')
                    ->label('Show Payments')
                    ->icon('heroicon-o-banknotes')
                    ->color('info')
                    ->action(fn ($record) => redirect(
        route('filament.admin.resources.sales-return-payments.index', [
            'sale_return_id' => $record->id, 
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
            ->columnSpan(1),

        DatePicker::make('payment_date')
            ->label('Date')
            ->default(now())
            ->required()
            ->columnSpan(1),

        TextInput::make('due_amount')
            ->label('Due Amount')
            ->default(fn ($record) => $record->due_amount)
            ->disabled()
            ->dehydrated(true)
            ->columnSpan(1),

        TextInput::make('amount')
            ->label('Amount')
            ->numeric()
            ->required()
            ->minValue(1)
            ->maxValue(fn ($record) => $record->due_amount)
            ->columnSpan(2)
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
            ->columnSpan(1),

       Forms\Components\Textarea::make('note')
            ->label('Note')
            ->columnSpanFull(),
    ])->columns(3)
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
                    ->visible(fn () => auth()->user()?->can('SaleReturn.delete')),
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
            'index' => Pages\ListSalesReturns::route('/'),
            'create' => Pages\CreateSalesReturn::route('/create'),
            'edit' => Pages\EditSalesReturn::route('/{record}/edit'),
            'invoice' => Pages\invoiceSaleReturn::route('/{record}/invoice'),

        ];
    }
       
    public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('SaleReturn.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('SaleReturn.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('SaleReturn.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('SaleReturn.create');
    }
}

