<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturnPyaments extends Model
{

     public $timestamps = false;
    protected $table = 'purchase_return_pyaments';
    
     protected $fillable = [
        'purchase_return_id',
        'reference',
        'payment_date',
        'due_amount',
        'amount',
        'method',
        'note',
    ];

    protected $casts = ['payment_date' => 'date',];
    

    public function purchasereturn()
    {
        return $this->belongsTo(PurchaseReturn::class, 'purchase_return_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
