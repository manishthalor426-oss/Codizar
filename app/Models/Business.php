<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = 
    [
        'name',
        'email',
        'address',
        'phone',
        'gstin',
        'currency',
        'timezone',
        'fical_year_start',
        'fical_year_end',
        'status',
        'user_id',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function suppliers()
    {
        return $this->hasMany(supplier::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

     public function categories()
    {
        return $this->hasMany(Categories::class);
    }

   public function quotations()
   {
    return $this->hasMany(quotations::class);
   }

   public function quotationitems()
   {
    return $this->hasMany(quotationitems::class);
   }

   public function Adjustments()
   {
    return $this->hasMany(Adjustments::class);
   }

   public function Adjustmentitems()
   {
    return $this->hasMany(Adjustmentitems::class);
   }

   public function Purchases(){
     return $this->hasMany(Purchases::class);
   }

    public function payments()
    {
        return $this->hasMany(purchasepayments::class);
    }

    public function purchasereturn()
    {
      return $this->hasMany(PurchaseReturn::class);
    }
    

    public function sales()
    {
        return $this->hasMany(Sales::class);
    }

    public function salesitems(){
        return $this->hasMany(Salesitems::class);
    }

    public function salespayment()
    {
        return $this->hasMany(pyamentsales::class);
    }

     public function salesreturn()
    {
        return $this->hasMany(SalesReturn::class);
    }

    public function salereturnitmes(){
        return $this->hasMany(SalesReturnItem::class);
    }

    public function salesreturnpayment()
    {
        return $this->hasMany(SalesReturnPayment::class);
    }


}
