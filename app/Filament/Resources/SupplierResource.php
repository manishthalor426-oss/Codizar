<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierResource\Pages;
use App\Filament\Resources\SupplierResource\RelationManagers;
use App\Models\supplier;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SupplierResource extends Resource
{
    protected static ?string $model = supplier::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Suppliers';


      public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) supplier::count();
        }

          return (string) supplier::where('business_id', $user->business_id)->count();
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Forms\Components\Card::make([
                    Forms\Components\TextInput::make('name')->required()->prefixIcon('heroicon-o-users'),
                    Forms\Components\TextInput::make('email')->unique(ignoreRecord: true)->email()->prefixIcon('heroicon-o-envelope'),
                    Forms\Components\TextInput::make('phone')->required()->maxLength(10)->rule('digits:10')->tel()->label('Mobile No.')->prefixIcon('heroicon-o-phone'),
                    Forms\Components\TextInput::make('billing_address')->nullable()->prefixIcon('heroicon-o-map-pin'),
                    Forms\Components\TextInput::make('shipping_address')->nullable()->prefixIcon('heroicon-o-map-pin'),
                    Forms\Components\TextInput::make('tax_number')->nullable()->label('GSTIN / Tax Number')->prefixIcon('heroicon-o-document-text'),
                    Forms\Components\TextInput::make('opening_balance')->numeric()
                    ->prefix(fn() => match (auth()->user()?->business?->currency ?? 'INR') {
                        'INR' => '₹',
                        'USD' => '$',
                    })
                    ->default(0)
                    ->dehydrated()
                    ->label('Opening_balance')->columnSpanfull(),
                     Forms\Components\Select::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->preload()
                ->required()
                ->visible(fn () => auth()->user()->hasRole('Super Admin')), 
                ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone')->badge()->searchable(),
                Tables\Columns\TextColumn::make('billing_address'),
                Tables\Columns\TextColumn::make('shipping_address'),
                Tables\Columns\TextColumn::make('tax_number'),
                Tables\Columns\TextColumn::make('opening_balance')->badge()->money(auth()->user()?->business?->currency ?? 'INR')->sortable(),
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
                    ->visible(fn () => auth()->user()?->can('supplier.delete')),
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
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('supplier.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('supplier.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('supplier.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('supplier.create');
    }
}
