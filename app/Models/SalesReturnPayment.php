<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReturnPayment extends Model
{
    protected $table = 'sales_return_payments';
    
    protected $fillable = [
        'sale_return_id',
        'reference',
        'payment_date',
        'due_amount',
        'amount',
        'method',
        'note',
    ];
    
 protected $casts = 
    ['payment_date' => 'date',];
    public function salesreturn()
    {
        return $this->belongsTo(SalesReturn::class, 'sale_return_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
