<?php

namespace Modules\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Food\Models\FoodSalePurchase;
use Modules\Food\Models\FoodSupplier;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['name','email','phone','address','description','image'];
    public function foodsupplier(){
        return $this->hasMany(FoodSupplier::class);
    }
    public function supplierpayment(){
        return $this->hasOne(SupplierPayment::class);
    }
    public function foodsalepurchase(){
        return $this->hasMany(FoodSalePurchase::class);
    }
}
