<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages;
use App\Filament\Resources\ExpenseResource\RelationManagers;
use App\Models\Expense;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationGroup = 'Expenses';

    public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) Expense::count();
        }

          return (string) Expense::where('business_id', $user->business_id)->count();
    }

    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                 Forms\Components\Card::make([
                Forms\Components\Section::make('Expense Profile')
                ->schema([
                   Forms\Components\TextInput::make('Refrence')
                   ->placeholder('EXP')
                   ->unique(ignoreRecord: true)
                   ->disabled(),
                 // ->hidden(),
                   Forms\Components\DatePicker::make('Date')
                   ->default(now())
                   ->reactive(),
                   Forms\Components\Select::make('categorie_id')
                   ->relationship('expenses', 'category', function($query){
                    if(!auth()->user()->hasRole('Super Admin')){
                    $query->where('business_id', auth()->user()->business_id);
                        
                    }
                   })
                   ->preload()->placeholder('Select Categoy'),
                   Forms\Components\TextInput::make('Amount')
                   ->numeric()
                   ->prefix('$')
                   ->step(0.01),
                   Forms\Components\Textarea::make('Details')
                   ->columnSpanFull()
                   ->rows(4)->nullable(),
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
                 Tables\Columns\TextColumn::make('Date')
            ->date('d-M-Y'),    
            Tables\Columns\TextColumn::make('Refrence'),
            Tables\Columns\TextColumn::make('expenses.category'),
            Tables\Columns\TextColumn::make('Amount')->money(auth()->user()?->business?->currency ?? 'INR'),
            Tables\Columns\TextColumn::make('Details'),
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
                    ->visible(fn () => auth()->user()?->can('Expense.delete')),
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
            'index' => Pages\ListExpenses::route('/'),
            'create' => Pages\CreateExpense::route('/create'),
            'edit' => Pages\EditExpense::route('/{record}/edit'),
        ];
    }

    public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('Expense.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('Expense.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('Expense.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('Expense.create');
    }
}
