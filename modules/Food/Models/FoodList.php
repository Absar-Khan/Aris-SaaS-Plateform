<?php

namespace Modules\Food\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodList extends Model
{
    use HasFactory;

    protected $fillable = ['name','unit','description'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Food\Database\Factories\FoodList::new();
    }
    public function foodpurchase(){
        return $this->hasMany(FoodPurchase::class);
    }
public function foodsalepurchase(){
    return $this->hasMany(FoodSalePurchase::class);
}
}
