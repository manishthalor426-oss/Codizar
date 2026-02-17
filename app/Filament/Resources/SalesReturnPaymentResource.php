<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SalesReturnPaymentResource\Pages;
use App\Filament\Resources\SalesReturnPaymentResource\RelationManagers;
use App\Models\SalesReturnPayment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SalesReturnPaymentResource extends Resource
{
    protected static ?string $model = SalesReturnPayment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   protected static bool $shouldRegisterNavigation = false;
    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 Tables\Columns\TextColumn::make('payment_date')->date('d-M-Y'),
                Tables\Columns\TextColumn::make('reference')->badge()->searchable(),
                Tables\Columns\TextColumn::make('amount')->money(auth()->user()?->business?->currency ?? INR),
                Tables\Columns\TextColumn::make('method'),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
        ->when(
            request('sale_return_id'),
            fn($q, $id) => $q->where('sale_return_id', $id),
        );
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
            'index' => Pages\ListSalesReturnPayments::route('/'),
            'create' => Pages\CreateSalesReturnPayment::route('/create'),
            'edit' => Pages\EditSalesReturnPayment::route('/{record}/edit'),
        ];
    }
}
