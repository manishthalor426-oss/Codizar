<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use App\Models\Sales;

class TopPendingBalances extends BaseWidget
{
    protected static ?string $heading = 'Top Pending Customers';

    


    protected function getTableQuery(): Builder
    {
        $businessId = auth()->user()->business_id;
        $isSuperAdmin = auth()->user()->hasRole('Super Admin');
        return Sales::query()
            ->select(
                'customers.id as id',
                'customers.name as customer_name',
                'customers.phone as mobile',

                DB::raw('SUM(sales.due_amount) as pending')
            )
            ->join('customers', 'sales.customer_id', '=', 'customers.id')
             ->when(!$isSuperAdmin, function ($q) use ($businessId) {
                $q->where('sales.business_id', $businessId);
            })
            ->groupBy('customers.id','customers.name','customers.phone')
            ->havingRaw('SUM(sales.due_amount) > 0')
            ->orderByDesc('pending');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('customer_name')
                ->label('Customer')
                ->searchable(query: function (Builder $query, string $search): Builder {
                return $query->where('customers.name', 'like', "%{$search}%");
                }),
            Tables\Columns\TextColumn::make('pending')
                ->label('Pending Amount')
                ->money(auth()->user()?->business?->currency ?? 'INR')
                ->sortable(),
            Tables\Columns\TextColumn::make('mobile')
                ->label('Mobile No.')
                ->badge(),     
        ];
    }

    protected function getTableEmptyStateHeading(): ?string
{
    return 'No Customer Found';
}
}
