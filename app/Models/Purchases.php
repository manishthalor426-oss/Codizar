<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchases extends Model
{

    protected $fillable = [
        'business_id',
        'supplier_id',
        'created_by',
        'reference',
        'purchase_date',
        'subtotal',
        'discount',
        'tax',
        'shipping',
        'grand_total',
        'paid_amount',
        'due_amount',
        'status',
        'payment_status',
        'purchase_methode',
        'note',
    ];

 protected $casts = [
        'purchase_date' => 'date',
    ];
    

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function purchaseitems()
    {
        return $this->hasMany(Purchaseitems::class, 'purchase_id');
    }

     public function supplier()
    {
        return $this->belongsTo(supplier::class, 'supplier_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payments()
    {
        return $this->hasMany(purchasepayments::class, 'purchase_id');
    }
   
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $businessId = auth()->user()->business_id ?? $model->business_id;


            $lastRecord = self::where('business_id', $businessId)
            ->orderBy('id', 'desc')
            ->first();
            
            // Last number nikaalo
            $lastNumber = 0;
            if ($lastRecord && preg_match('/PR-(\d+)/', $lastRecord->reference, $matches)) {
                $lastNumber = (int) $matches[1];
            }

            // Increment aur pad
            $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

            // Reference set karo
            $model->reference = 'PR-' . $nextNumber;
        });
    }

}
