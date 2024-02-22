<?php

namespace Modules\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Food\Models\FoodSalePurchase;
use Modules\Food\Models\FoodSupplier;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\LivestockPurchase\Models\LivestockPurchase;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['name','email','phone','address','description','image'];

    public function supplierpayment(){
        return $this->hasOne(SupplierPayment::class);
    }

    public function foodpurchase()
    {
        return $this->hasMany(FoodPurchase::class);
    }

    public function livestockpurchase()
    {
        return $this->hasMany(LivestockPurchase::class);
    }
}
