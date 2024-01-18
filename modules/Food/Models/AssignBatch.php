<?php

namespace Modules\Food\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Shed\Models\Shed;
use Modules\Shed\Models\ShedAssign;

class AssignBatch extends Model
{
    use HasFactory;

    protected $fillable = ['demand','shed','batch','description'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Food\Database\Factories\AssignBatch::new();
    }
    public function shed(){
        return $this->belongsTo(Shed::class);
    }
    public function foodlist(){
        return $this->belongsTo(FoodList::class);
    }
    public function shedassign(){
        return $this->belongsTo(ShedAssign::class);
    }
    public function foodsalepurchase(){
        return $this->hasOne(FoodSalePurchase::class);
    }
    public function fooddistribute(){
        return $this->hasOne(FoodDistribute::class);
    }
}
