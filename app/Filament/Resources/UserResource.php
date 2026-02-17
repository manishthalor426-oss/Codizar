<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make([
                 Forms\Components\Section::make('User Profile')
                    ->schema([
                 Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                 Forms\Components\TextInput::make('email')
                 ->email()
                 ->unique(ignoreRecord: true)
                 ->required()
                 ->maxLength(255),
                 Forms\Components\TextInput::make('password')
                 ->password()
                 ->dehydrateStateUsing(fn (?string $state): string => Hash::make($state))
                 ->dehydrated(fn (?string $state): bool => filled($state))
                 ->required(fn ($livewire) =>  $livewire instanceof CreatUser)
                 ->maxLength(255),
                 Forms\Components\TextInput::make('confirm_password')
                 ->same('password')
                  ->password()
                ->dehydrated(false)
                ->maxLength(255),
                Forms\Components\Select::make('roles')
                ->relationship('roles', 'name')
                ->preload()
                ->searchable()
                ->required(),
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
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('roles.name')
                ->badge()
                ->searchable(),

                // Tables\Columns\TextColumn::make('email_verified_at')
                //     ->dateTime()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                    ->visible(fn () => auth()->user()?->can('user.delete')),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static  function canViewAny(): bool 
    {
        return auth()->user()?->can('user.view');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->can('user.edit');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->can('user.delete');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->can('user.create');
    }
}
