<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReturn extends Model
{

    protected $table = 'sales_returns';
    protected $fillable = [
        'business_id',
        'customer_id',
        'created_by',
        'reference',
        'date',
        'subtotal',
        'order_discount',
        'order_tax',
        'shipping',
        'grand_total',
        'paid_amount',
        'due_amount',
        'status',
        'payment_status',
        'sales_method',
        'note',
        'sale_id',
    ];

     protected $casts = 
    ['date' => 'date',];

     public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function salereturnitmes()
    {
        return $this->hasMany(SalesReturnItem::class, 'sales_return_id');
    }

     public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // public function users()
    // {
    //     return $this->belongsTo(User::class, 'created_by');
    // }

    public function payments()
    {
        return $this->hasMany(SalesReturnPayment::class, 'sale_return_id');
    }

    public function sale()
    {
        return $this->belongsTo(Sales::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function($model){

            $businessId = auth()->user()?->business_id ?? $model->business_id;


            $lastRecord = self::where('business_id', $businessId)
                          ->orderBy('id', 'desc')
                          ->first();

             $lastNumber = 0;

             if($lastRecord && $lastRecord->reference){

                $numberpart = str_replace('SLRN-', '', $lastRecord->reference);

                $lastNumber = (int) $numberpart;
             }

               $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

                $model->reference = ('SLRN-'.$nextNumber);
    });
}
}
