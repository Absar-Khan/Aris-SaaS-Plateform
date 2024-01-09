<?php

namespace Modules\Food\Models;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodSalePurchase extends Model
{
    use HasFactory;

    protected $fillable = ['foodlist_id','quantity','unit_price','discount','total'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return FoodSalePurchase::new();
    }
    public function foodlist(){
        return $this->belongsTo(FoodList::class);
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }
}
