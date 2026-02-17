<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategories extends Model
{
     
    protected $table = 'expense_categories';

    protected $fillable = [
        'category',
        'Description',
        'business_id',
    ];

   
    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'categorie_id');
    }

}
