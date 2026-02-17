<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class purchasepayments extends Model
{
    public $timestamps = false;
     protected $fillable = [
        'purchase_id',
        'reference',
        'payment_date',
        'due_amount',
        'amount',
        'method',
        'note',
    ];
    

    protected $casts = ['payment_date' => 'date',];

    public function purchase()
    {
        return $this->belongsTo(Purchases::class, 'purchase_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
