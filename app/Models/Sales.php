<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
   use Illuminate\Support\Facades\Log;


class Sales extends Model
{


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
    ];

    protected $casts = 
    ['date' => 'date',];

     public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function saleitmes()
    {
        return $this->hasMany(Salesitems::class, 'sale_id');
    }

     public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payments()
    {
        return $this->hasMany(pyamentsales::class);
    }


protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        $businessId = auth()->user()->business_id ?? $model->business_id;

        // Latest reference for this business
        $lastRecord = self::where('business_id', $businessId)
                          ->orderBy('id', 'desc')
                          ->first();

        $lastNumber = 0;

        if ($lastRecord && preg_match('/SL-(\d+)/', $lastRecord->reference, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

        $model->reference = 'SL-' . $nextNumber;
    });
}


}
