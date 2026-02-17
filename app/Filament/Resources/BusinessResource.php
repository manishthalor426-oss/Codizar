<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessResource\Pages;
use App\Filament\Resources\BusinessResource\RelationManagers;
use App\Models\Business;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use DateTimeZone;

class BusinessResource extends Resource
{

    protected static ?string $model = Business::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Business';

      public static function getNavigationBadge() : ?string
    {
        $user = auth()->user();

        if($user->hasRole('Super Admin')){

            return (string) Business::count();
        }

          return (string) Business::where('id', $user->business_id)->count();
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make([
                    Forms\Components\Section::make('Business Profile')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                        ->label('Business Name')
                        ->required(),
                        Forms\Components\TextInput::make('email')
                        ->label('email')
                        ->email()
                        ->unique(ignoreRecord: true)
                        ->hidden(fn() => !auth()->user()->hasRole('Super Admin'))
                        ->required(),
                        Forms\Components\TextInput::make('password')
                        ->password()
                        ->dehydrated(true)
                        ->hidden(fn() => !auth()->user()->hasRole('Super Admin'))
                        ->revealable(),
                        Forms\Components\TextInput::make('phone')
                        // ->numeric()
                        ->tel()
                        ->label('Mobile No.')
                        ->maxLength(10)
                        ->rule('digits:10')
                        ->required(),
                        Forms\Components\TextInput::make('address')
                        ->label('Address')
                        ->required(),


                        Forms\Components\TextInput::make('gstin')
                        ->label('GSTIN / Tax ID')
                        ->required(),
                        Forms\Components\Select::make('currency')
                        ->options(['INR' => 'Indian Rupee (₹)',
                         'USD' => 'US Dollar ($)',])
                        ->required()
                        ->default('INR')
                        ->helperText('Chose your currency'),
                        Forms\Components\Select::make('timezone')
                        ->options(collect(DateTimeZone::listIdentifiers())
                         ->mapWithKeys(fn ($tz) => [$tz => $tz]))
                        ->required()
                        ->searchable(),
                        Forms\Components\DatePicker::make('fical_year_start')
                        ->label('Fiscal year start')
                        ->minDate(now()->startofDay())
                        ->maxDate(now()->addYear(5)),
                        Forms\Components\DatePicker::make('fical_year_end')
                        ->label('Fiscal year end')
                        ->minDate(now())
                        ->maxDate(now()->addYear(5)),
                        Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'Active' => 'Active',
                            'Inactive' => 'Inactive'
                        ])->columnSpan(2),
                    ])->columns(2)
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('address')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('gstin')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('currency')->badge(),
                Tables\Columns\TextColumn::make('timezone')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status'),
            ])
            ->filters([
                
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                ->visible(fn () => auth()->user()->hasRole('Super Admin')),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->hasRole('Super Admin')),
                ]),
            ]);
    }

   public static function getEloquentQuery(): Builder
    {
        $query =  parent::getEloquentQuery();

        if(auth()->user()->hasRole('Super Admin')){
            return $query;
        }
       return $query->where('id', auth()->user()->business_id);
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
            'index' => Pages\ListBusinesses::route('/'),
            'create' => Pages\CreateBusiness::route('/create'),
            'edit' => Pages\EditBusiness::route('/{record}/edit'),
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('business.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('business.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('Super Admin');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('Super Admin');
    }
}
