<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;
use App\Models\Purchases;
use Illuminate\Database\Eloquent\Builder;


class PendingBalances extends BaseWidget
{
    protected static ?string $heading = 'Top Pending Supplier';

    protected function getTableQuery(): Builder
    {
        $businessId = auth()->user()->business_id;
        $isSuperAdmin = auth()->user()->hasRole('Super Admin');
        return Purchases::query()
            ->select(
                'suppliers.id as id',
                'suppliers.name as customer_name',
                'suppliers.phone as mobile',

                DB::raw('SUM(purchases.due_amount) as pending')
            )
            ->join('suppliers', 'purchases.supplier_id', '=', 'suppliers.id')
             ->when(!$isSuperAdmin, function ($q) use ($businessId) {
                $q->where('purchases.business_id', $businessId);
            })
            ->groupBy('suppliers.id','suppliers.name','suppliers.phone')
            ->havingRaw('SUM(purchases.due_amount) > 0')
            ->orderByDesc('pending');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('customer_name')
                ->label('Customer')
                 ->searchable(query: function (Builder $query, string $search): Builder {
                    return $query->where('suppliers.name', 'like', "%{$search}%");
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
    return 'No Supplier Found';
}
}
