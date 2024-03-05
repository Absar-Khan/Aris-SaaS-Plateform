<?php

namespace Modules\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Illuminate\Database\Eloquent\Builder;
use Modules\Vaccine\Models\VaccinePurchase;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';
    protected $fillable = ['owner_id','name','email','phone','address','description','image'];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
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

    public function vaccinepurchase()
    {
        return $this->hasMany(VaccinePurchase::class);
    }
}
