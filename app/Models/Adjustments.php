<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adjustments extends Model
{

  protected $fillable = 
  [
        'reference',
        'date',
        'note',
        'business_id',
        'created_by',
  ];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function items()
    {
        return $this->hasMany(Adjustmentitems::class, 'adjustment_id');
    }

    
  protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Latest reference fetch karo
            $lastRecord = self::orderBy('id', 'desc')->first();
            
            // Last number nikaalo
            $lastNumber = 0;
            if ($lastRecord && preg_match('/ADJ-(\d+)/', $lastRecord->reference, $matches)) {
                $lastNumber = (int) $matches[1];
            }

            // Increment aur pad
            $nextNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);

            // Reference set karo
            $model->reference = 'ADJ-' . $nextNumber;
        });
    }

}
