<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salesitems extends Model
{
     protected $fillable = [
        'sale_id',
        'business_id',
        'product_id',
        'product_name',
        'code',
        'quantity',
        'cost_price',
        'tax',
        'discount',
        'unit_price',
        'subtotal',
    ];



    public function sales()
    {
        return $this->belongsTo(Sales::class, 'sale_id');
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    protected static function booted()
{
    static::creating(function ($item) {

        if ($item->business_id) {
            return;
        }

        if ($item->sales && $item->sales->business_id) {
            $item->business_id = $item->sales->business_id;
            return;
        }

        if (auth()->check()) {
            $item->business_id = auth()->user()->business_id;
        }
    });
}

}
