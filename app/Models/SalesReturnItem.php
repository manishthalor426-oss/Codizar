<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReturnItem extends Model
{

    protected $table = 'sales_return_items';
    
    protected $fillable = [
         'sales_return_id',
        'product_name',
        'salesitem_id',
        'business_id',
        'code',
        'product_id',
        'quantity',
        'cost_price',
        'tax',
        'discount',
        'unit_price',
        'subtotal',
    ];


    public function sales()
    {
        return $this->belongsTo(SalesReturn::class, 'sales_return_id');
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

            if($item->sales->business_id){
                $item->business_id = $item->sales->business_id;
                return;
            }
            $item->business_id = auth()->user()?->business_id;
        });
}
}
