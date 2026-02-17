<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    
      protected $fillable = [
        'reference',
        'Date',
        'categorie_id',
        'Amount',
        'details',
        'business_id',
    ];

  
    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }
     public function expenses()
    {
        return $this->belongsTo(ExpenseCategories::class, 'categorie_id');
    }


     protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Latest reference fetch karo
            $lastRecord = self::orderBy('id', 'desc')->first();
            
            // Last number nikaalo
            $lastNumber = 0;
            if ($lastRecord && preg_match('/EXP-(\d+)/', $lastRecord->Refrence, $matches)) {
                $lastNumber = (int) $matches[1];
            }

            // Increment aur pad
            $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

            // Reference set karo
            $model->Refrence = 'EXP-' . $nextNumber;
        });
    }
}
