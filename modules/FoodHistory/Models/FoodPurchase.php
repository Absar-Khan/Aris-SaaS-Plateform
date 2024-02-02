<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Supplier\Models\Supplier;

class FoodPurchase extends Model
{
    use HasFactory;

    protected $fillable = ['foodlist_id','unit_price','quantity','discount','total'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return FoodPurchase::new();
    }

    public function foodlist()
    {
        return $this->belongsTo(FoodList::class);
    }
    Public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function distributes()
    {
        return $this->hasMany(FoodDistribute::class, 'assignbatch_id', 'id');
    }
    public function foodwaste()
    {
        return $this->hasMany(FoodWaste::class);
    }
}
