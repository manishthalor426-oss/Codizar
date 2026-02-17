<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PyamentsalesResource\Pages;
use App\Filament\Resources\PyamentsalesResource\RelationManagers;
use App\Models\pyamentsales;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PyamentsalesResource extends Resource
{
    protected static ?string $model = pyamentsales::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   protected static bool $shouldRegisterNavigation = false;
    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 Tables\Columns\TextColumn::make('payment_date')->date('d-M-Y'),
                Tables\Columns\TextColumn::make('reference')->badge()->searchable(),
                Tables\Columns\TextColumn::make('amount')->money(auth()->user()?->business?->currency ?? 'INR'),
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
            request('sales_id'),
            fn($q, $prid) => $q->where('sales_id', $prid),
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
            'index' => Pages\ListPyamentsales::route('/'),
            'create' => Pages\CreatePyamentsales::route('/create'),
            'edit' => Pages\EditPyamentsales::route('/{record}/edit'),
        ];
    }
}
