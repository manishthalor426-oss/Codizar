<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $fillable =
    [
        'categorie_code',
        'categorie_name',
        'business_id',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'categorie_id');
    }
}
