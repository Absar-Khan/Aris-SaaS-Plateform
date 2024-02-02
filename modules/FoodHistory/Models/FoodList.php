<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Setting\Models\Unit;

class FoodList extends Model
{
    use HasFactory;

    protected $fillable = ['unit_id','name','description'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return FoodList::new();
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function assignbatch()
    {
        return $this->hasMany(AssignBatch::class,'foodlist_id');
    }
    public function foodpurchase()
    {
        return $this->hasMany(FoodPurchase::class);
    }
}
