<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Home';


  
    public function getWidgets(): array
    {
        return [
             \App\Filament\Widgets\FinanceStats::class,
             \App\Filament\Widgets\TodaySaleschart::class,
             \App\Filament\Widgets\TodayExpensevsprofitchart::class,
            \App\Filament\Widgets\PaymentChart::class,
            \App\Filament\Widgets\ExpensePaymentchart::class,
            \App\Filament\Widgets\SalesPurchaseChart::class,
            \App\Filament\Widgets\TopPendingBalances::class,
            \App\Filament\Widgets\PendingBalances::class,
            
            
        ];
    }
}
