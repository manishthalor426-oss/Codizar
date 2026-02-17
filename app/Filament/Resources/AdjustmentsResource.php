<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdjustmentsResource\Pages;
use App\Filament\Resources\AdjustmentsResource\RelationManagers;
use App\Models\Adjustments;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;


class AdjustmentsResource extends Resource
{
    protected static ?string $model = Adjustments::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog';

    protected static ?string $navigationGroup = 'Stock Adjustments';

      public static function getNavigationBadge() : ?string
    {
        return (string) Adjustments::where('business_id', auth()->user()?->business_id)->count();
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
              Forms\Components\Card::make()
->schema([


Forms\Components\Select::make('product_id')
 ->prefixIcon('heroicon-o-magnifying-glass')
->label('Product')
->searchable()
->getSearchResultsUsing(function (?string $search = null) {
$search = $search ?? '';
return \App\Models\Product::where('business_id', auth()->user()->business_id)
->when($search !== '', function ($query) use ($search) {
$query->where(function ($q) use ($search) {
$q->where('product_name', 'like', "%{$search}%")
->orWhere('code', 'like', "%{$search}%");
});
})
->limit(20)
->get()
->mapWithKeys(fn($product) => [
$product->id => "{$product->product_name} | {$product->code}",
]);
})
->afterStateUpdated(function ($state, callable $get, callable $set) {
if (!$state) return;
$product = \App\Models\Product::find($state);
if (!$product) return;
$items = $get('items') ?? [];
if (collect($items)->pluck('product_id')->contains($product->id)) {
Notification::make()
->title('This product is already added!')
->danger()
->send();
$set('product_id', null);
return;
}
$items[] = [
'product_id' => $product->id,
'product_name' => $product->product_name,
'code' => $product->code,
'stock' => $product->quantity,
'quantity' => 1,
];
$set('items', $items);
$set('product_id', null);
})
->reactive(),
])
->columnSpan(6),

                Forms\Components\Card::make([
                Forms\Components\TextInput::make('reference')->readOnly()
                ->placeholder('ADJ')
                ->label('Reference')
                ->dehydrated(),
                Forms\Components\DatePicker::make('date')
                ->label('Date')
                ->default(now())
                ->required()
                ->date(),
                Forms\Components\Repeater::make('items')
                ->relationship('items')
                ->disableItemCreation()
                // ->dehydrated()
                ->default([])
                ->reactive()
                ->hidden(fn($get) => empty($get('items')))
                ->schema([
                    Forms\Components\TextInput::make('product_name')
                    ->label('Product Name')
                    ->readOnly()
                    ->dehydrated(),
                     Forms\Components\Hidden::make('product_id')
                ->dehydrated(),
                    Forms\Components\TextInput::make('code')
                    ->label('code')
                    ->readOnly()
                    ->dehydrated(),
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
                    // ->default(1)
                    ->dehydrated()
                    ->label('Quantity')
                    ->reactive()
                    ->numeric(),
                    Forms\Components\Select::make('type')
                    ->options([
                        'addition' => '(+) Addition',
                        'subtraction' => '(-) Subtraction',
                     ])
                    ->reactive()
                    ->dehydrated(),
                ])->columns(5)->columnSpanfull(),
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
                           ])->columns(2)->columnSpan(6)
                        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')
                ->date('d-M-Y')
                ->sortable(),
                Tables\Columns\TextColumn::make('reference')->searchable()->sortable(),
                 Tables\Columns\TextColumn::make('products_count')
                ->label('Products')
                ->getStateUsing(fn ($record) =>  count($record->items) ?? 0)
                ->sortable(),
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
                
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()?->can('Adjustment.delete')),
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
            'index' => Pages\ListAdjustments::route('/'),
            'create' => Pages\CreateAdjustments::route('/create'),
            'edit' => Pages\EditAdjustments::route('/{record}/edit'),
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('Adjustment.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('Adjustment.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('Adjustment.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('Adjustment.create');
    }
}
