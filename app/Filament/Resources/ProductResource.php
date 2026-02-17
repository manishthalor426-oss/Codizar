<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Products';

    protected static ?int $navigationSort = 2;


     public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) Product::count();
        }

          return (string) Product::where('business_id', $user->business_id)->count();
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Forms\Components\Card::make([
                Forms\Components\Section::make('Product Profile')
                ->schema([
                Forms\Components\TextInput::make('product_name')
                ->label('Product Name')
                ->required(),
                Forms\Components\TextInput::make('code')
                ->label('Code')->required()->unique(ignoreRecord: true),
                Forms\Components\Select::make('categories_id')
                ->relationship('categories','categorie_name', function ($query){
                    if(!auth()->user()->hasRole('Super Admin')){
                    $query->where('business_id', auth()->user()->business_id);
                    }
                })
                ->preload()->placeholder('Select Categoy'),
                Forms\Components\TextInput::make('cost')
                ->required()
                ->prefix(fn() => match (auth()->user()?->business?->currency ?? 'INR') {
                    'INR' => '₹',
                    'USD' => '$',
                })
                ->numeric()
                ->label('Cost'),
                Forms\Components\TextInput::make('price')
                ->prefix(fn() => match (auth()->user()?->business?->currency ?? 'INR') {
                    'INR' => '₹',
                    'USD' => '$',
                })
                ->numeric()
                ->label('Price')
                ->required(),
                Forms\Components\TextInput::make('quantity')
                ->numeric()
                ->required(),
                Forms\Components\TextInput::make('alert_quantity')
                ->label('Alert Quantity')
                ->numeric()
                ->required(),
                Forms\Components\TextInput::make('tax')
                ->label('Tax (%)')
                ->numeric()
                ->required(),
                Forms\Components\Select::make('tax_type')
                ->options([
                  'Exclusive' => 'Exclusive',
                  'Inclusive' => 'Inclusive',
                ])
                ->required()
                ->placeholder('Select Tax Type')
                ->searchable()
                ->label('Tax type'),
                Forms\Components\Textarea::make('note')
                ->label('Note'),
                Forms\Components\FileUpload::make('product_img')
                 ->directory('products')
                 ->image()       
                // ->multiple()
                ->required()
                ->columnSpanfull(),
                 Forms\Components\Select::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->preload()
                ->required()
                ->visible(fn () => auth()->user()->hasRole('Super Admin')), 
                ])->columns(2)    
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 Tables\Columns\ImageColumn::make('product_img')
                ->label('Image') 
                ->rounded(),
                Tables\Columns\TextColumn::make('categories.categorie_name')->label('Category')
                ->searchable()
                ->sortable(),
                Tables\Columns\TextColumn::make('product_name')->searchable()
                ->label('Name')
                ->sortable(),
                Tables\Columns\TextColumn::make('code')->sortable(),
                Tables\Columns\TextColumn::make('cost')->money(auth()->user()?->business?->currency ?? 'INR'),
                Tables\Columns\TextColumn::make('price')->money(auth()->user()?->business?->currency ?? 'INR'),
                Tables\Columns\TextColumn::make('quantity'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->visible(fn () => auth()->user()->hasRole('Super Admin')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()?->can('product.delete')),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('product.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('product.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('product.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('product.create');
    }
}
