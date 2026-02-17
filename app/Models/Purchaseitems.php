<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchaseitems extends Model
{
     protected $fillable = [
         'purchase_id',
         'product_name',
         'code',
         'cost_price',
         'unit_price',
         'subtotal',
        'business_id',
        'product_id',
        'quantity',
        'tax',
        'discount',
    ];


    public function purchase()
    {
        return $this->belongsTo(Purchases::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

     protected static function booted()
    {
        static::creating(function ($item) {
            if($item->business_id){
                return;
            }

            if($item->purchase->business_id){
                $item->business_id = $item->purchase->business_id;
                return;
            }
            $item->business_id = auth()->user()?->business_id;
        });
}
}
