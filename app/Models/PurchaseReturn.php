<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    protected $table = 'purchase_returns';
    
    protected $fillable = [
        'business_id',
        'supplier_id',
        'created_by',
        'reference',
        'date',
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
        'purchase_id',
    ];



protected $casts = [

    'date' => 'date',
];
    

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function purchasreturneitems()
    {
        return $this->hasMany(PurchaseReturnitmes::class, 'purchase_return_id');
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
        return $this->hasMany(PurchaseReturnPyaments::class);
    }

     public function purchase()
     {
        return $this->belongsTo(Purchases::class);
     }

      protected static function boot()
    {
        parent::boot();

        static::creating(function($model){
            $businessId = auth()->user()?->business_id ?? $model->business_id;


            $lastRecord = self::where('business_id', $businessId)
                          ->orderBy('id', 'desc')
                          ->first();

             $lastNumber = 0;

             // dd($lastRecord);

             if($lastRecord && $lastRecord->reference){

                $numberpart = str_replace('PRRN-', '', $lastRecord->reference);

                $lastNumber = (int) $numberpart;
             }

              $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

                $model->reference = ('PRRN-'.$nextNumber);


    });
}
   
}
