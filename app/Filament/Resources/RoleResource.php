<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource\RelationManagers;
use Spatie\Permission\Models\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'settings';
    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make([
                Forms\Components\Section::make('Role Profile')
                ->schema([
                    Forms\Components\TextInput::make('name')
                ->required()
                ->unique(ignoreRecord: true),
                 Forms\Components\Select::make('permissions')
                 ->relationship('permissions', 'name')
                 ->searchable()
                 ->preload()
                 ->required()
                 ->multiple(),
                ])->columns(2)    
                

                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('permissions.name')->searchable()
                ->badge(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                ->visible(fn () => auth()->user()->hasRole('Super Admin')),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }

     public static  function canViewAny(): bool 
    {
        return auth()->user()->hasRole('Super Admin');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole('Super Admin');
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
