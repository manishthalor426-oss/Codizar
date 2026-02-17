<?php

use Illuminate\Support\Facades\Route;
use App\Models\Sales;
use App\Models\SalesReturn;
use App\Models\Purchases;
use App\Models\PurchaseReturn;



use App\Http\Controllers\SalesPrintController;




Route::get('/', function () {
    return view('brand');
});

// Route::get('/a', function () {
//     return view('welcome');
// });
// Route::get('/invoice/pdf/{sale}', function (Sale $sale) {

//     $sale->load(['saleitmes.product','customer','business']);

//     $pdf = Pdf::loadView('emails.pos-invoice', compact('sale'))
//         ->setPaper('A4', 'portrait');

//     return $pdf->download('Invoice-'.$sale->reference.'.pdf');

// })->name('invoice.pdf');


Route::get('/invoice/{sale}', function (Sales $sale) {
    return view('emails.sales-invoice', compact('sale'));
})->name('invoice.view');


Route::get('/sales/print', [SalesPrintController::class, 'index'])->name('sales.print');
Route::get('/saleReturn/print', [SalesPrintController::class, 'SaleReturn'])->name('saleReturn.print');
Route::get('/purchase/print', [SalesPrintController::class, 'Purchase'])->name('purchase.print');
Route::get('/PurchaseReturn/print', [SalesPrintController::class, 'PurchaseReturn'])->name('purchase-return.print');



