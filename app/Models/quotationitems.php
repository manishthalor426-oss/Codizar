<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class quotationitems extends Model
{
   
    protected $fillable = [
        'quotation_id',
        'product_id',
        'quantity',
        'final_price',
        'tax',
        'stock',
        'discount',
        'product_name',
        'business_id',
    ]; 

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function quotations()
    {
        return $this->belongsTo(quotations::class, 'quotation_id');
    }

    public function products()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

     protected static function booted()
    {
        static::creating(function ($item) {
            $item->business_id = auth()->user()?->business_id;
        });
}
}
