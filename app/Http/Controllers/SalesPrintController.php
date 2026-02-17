<?php

namespace App\Http\Controllers;
use App\Models\Sales;
use App\Models\SalesReturn;
use App\Models\Purchases;
use App\Models\PurchaseReturn;



use Illuminate\Http\Request;

class SalesPrintController extends Controller
{
     public function index()
    {
        $sales = auth()->user()->hasRole('Super Admin')
            ? Sales::all()
            : Sales::where('business_id', auth()->user()->business_id)->get();

        return view('filament.sales.print-table', compact('sales'));
    }


    public function SaleReturn()
    {
        $sales = auth()->user()->hasRole('Super Admin')
        ? SalesReturn::all()
        : SalesReturn::where('business_id', auth()->user()->business_id)->get();
                return view('filament.sales.print-table', compact('sales'));
    }

    public function Purchase()
    {
        $sales = auth()->user()->hasRole('Super Admin')
        ? Purchases::all()
        : Purchases::where('business_id', auth()->user()->business_id)->get();
        return view('filament.sales.print-purchase',compact('sales'));
    }

     public function PurchaseReturn()
    {
        $sales = auth()->user()->hasRole('Super Admin')
        ? PurchaseReturn::all()
        : PurchaseReturn::where('business_id', auth()->user()->business_id)->get();
        return view('filament.sales.print-purchase-return',compact('sales'));
    }
}
