<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pyamentsales extends Model
{
      protected $fillable = [
        'sales_id',
        'reference',
        'payment_date',
        'amount',
        'method',
        'note',
    ];

     protected $casts = 
    ['payment_date' => 'date',];
    

    public function sales()
    {
        return $this->belongsTo(Sales::class, 'sales_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
