<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturnitmes extends Model
{

    protected $table = 'purchase_returnitmes';
    
      protected $fillable = [
        'purchase_return_id',
        'business_id',
        'product_id',
        'quantity',
        'final_price',
        'tax',
        'discount',
        'product_name',
        'code',
        'unit_price',
        'subtotal',
        'purchaseitem_id',
    ];

    public function purchasereturn()
    {
        return $this->belongsTo(PurchaseReturn::class, 'purchase_return_id');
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

            if($item->purchasereturn->business_id){
                $item->business_id = $item->purchasereturn->business_id;
                return;
            }
            $item->business_id = auth()->user()?->business_id;
        });
}
}
