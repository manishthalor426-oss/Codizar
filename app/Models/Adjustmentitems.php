<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adjustmentitems extends Model
{
    // protected $table = 'adjustmentitems';

    protected $fillable =
    [
       'adjustment_id',
       'product_id',
        'product_name',
        'code',
        'stock',
        'quantity',
         'type',
        'business_id',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

     public function adjustment()
    {
        return $this->belongsTo(Adjustments::class, 'adjustment_id');
    }


public function products()
{
    return $this->belongsTo(Product::class, 'product_id');
}



    protected static function booted()
    {
        // ✅ BEFORE CREATE
        static::creating(function ($item) {
            $item->business_id = auth()->user()?->business_id;
        });

        // ✅ AFTER CREATE
        static::created(function ($item) {
            self::applyStock($item);
        });

        // ✅ AFTER UPDATE (EDIT case)
        static::updated(function ($item) {

            if (
                $item->wasChanged('quantity') ||
                $item->wasChanged('type')
            ) {
                // 🔁 undo old
                self::undoStock($item, $item->getOriginal());
                // ✅ apply new
                self::applyStock($item);
            }
        });

        // ✅ AFTER DELETE
        static::deleted(function ($item) {
            self::undoStock($item);
        });
    }

    // ==========================
    // STOCK HELPERS
    // ==========================

    protected static function applyStock($item)
    {
        $product = Product::find($item->product_id);
        if (! $product) return;

        if ($item->type === 'addition') {
            $product->quantity += (int) $item->quantity;
        } else {
            if ($product->quantity < $item->quantity) {
                throw new \Exception('Stock not enough');
            }
            $product->quantity -= (int) $item->quantity;
        }

        $product->save();
    }

    protected static function undoStock($item, $original = null)
    {
        $product = Product::find($item->product_id);
        if (! $product) return;

        $type = $original['type'] ?? $item->type;
        $qty  = (int) ($original['quantity'] ?? $item->quantity);

        if ($type === 'addition') {
            $product->quantity -= $qty;
        } else {
            $product->quantity += $qty;
        }

        $product->save();
    }

}
