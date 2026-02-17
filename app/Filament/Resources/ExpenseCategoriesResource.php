<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseCategoriesResource\Pages;
use App\Filament\Resources\ExpenseCategoriesResource\RelationManagers;
use App\Models\ExpenseCategories;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ExpenseCategoriesResource extends Resource
{
    protected static ?string $model = ExpenseCategories::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Expenses';

    public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) ExpenseCategories::count();
        }

          return (string) ExpenseCategories::where('business_id', $user->business_id)->count();
    }



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Forms\Components\Card::make([
        Forms\Components\Section::make('Category Profile')
        ->schema([
            Forms\Components\TextInput::make('category')
        ->label('Category Name')
        ->required(),
        Forms\Components\Textarea::make('Description')
        ->nullable(),
         Forms\Components\Select::make('business_id')
                ->label('Business')
                ->relationship('business', 'name')
                ->preload()
                ->required()
                ->visible(fn () => auth()->user()->hasRole('Super Admin')),
        ])->columns(2),
        ])
        
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 Tables\Columns\TextColumn::make('category'),
               Tables\Columns\TextColumn::make('Description'),
                Tables\Columns\TextColumn::make('expenses_count')
    ->label('Expenses Count')
    ->counts('expenses') 
    ->sortable()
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
                    ->visible(fn () => auth()->user()?->can('exp-category.delete')),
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
            'index' => Pages\ListExpenseCategories::route('/'),
            'create' => Pages\CreateExpenseCategories::route('/create'),
            'edit' => Pages\EditExpenseCategories::route('/{record}/edit'),
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('exp-category.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('exp-category.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('exp-category.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('exp-category.create');
    }
}
