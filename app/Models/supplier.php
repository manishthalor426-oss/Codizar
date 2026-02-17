<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{
    
    protected $fillable = 
    [
        'name',
        'email',
        'phone',
        'billing_address',
        'shipping_address',
        'tax_number',
        'opening_balance',
        'business_id',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
}
