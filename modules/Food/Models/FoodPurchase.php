<?php

namespace Modules\Food\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodPurchase extends Model
{
    use HasFactory;

    protected $fillable = ['foodlist_id','unit_price','quantity','discount','total','supplier_id'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Food\Database\Factories\FoodPurchase::new();
    }
    public function foodlist(){
        return $this->belongsTo(FoodList::class);
    }

    public function foodsupplier(){
        return $this->belongsTo(FoodSupplier::class);
    }
}
