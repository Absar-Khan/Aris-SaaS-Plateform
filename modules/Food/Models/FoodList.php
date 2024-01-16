<?php

namespace Modules\Food\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Setting\Models\Unit;
use Modules\Shed\Models\ShedAssign;

class FoodList extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'unit', 'description'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Food\Database\Factories\FoodList::new();
    }
    public function foodpurchase()
    {
        return $this->hasMany(FoodPurchase::class);
    }
    public function foodsalepurchase()
    {
        return $this->hasMany(FoodSalePurchase::class);
    }
    public function assignbatch()
    {
        return $this->hasMany(AssignBatch::class);
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function fooddistribute(){
        return $this->belongsTo(FoodDistribute::class);
    }
}
