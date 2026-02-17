<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    
protected $fillable = [
        'product_name',
        'code',
        'categories_id',
        'cost',
        'price',
        'quantity',
        'alert_quantity',
        'tax',
        'tax_type',
        'note',
        'product_img',
        'business_id',
    ];


   
    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

     public function categories()
    {
        return $this->belongsTo(Categories::class, 'categories_id');
    }

    public function quotationitems()
    {
        return $this->hasMany(quotationitems::class, 'product_id');
    }
}
