<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class quotations extends Model
{

     protected $fillable = [
        'customer_id',
        'reference',
        'date',
        'tax',
        'discount',
        'shipping',
        'subtotal',
        'grand_total',
        'status',
        'note',
        'business_id',
    ];
    

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function quotationitems()
    {
        return $this->hasMany(quotationitems::class, 'quotation_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

     protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $lastRecord = self::orderBy('id', 'desc')->first();

            $lastNumber = 0;
            if ($lastRecord && preg_match('/QT-(\d+)/', $lastRecord->reference, $matches)) {
                $lastNumber = (int) $matches[1];
            }

            $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
            $model->reference = 'QT-' . $nextNumber;
        });
    }
}
