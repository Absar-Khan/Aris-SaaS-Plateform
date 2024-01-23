<?php

namespace Modules\Food\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Shed\Models\ShedAssign;

class FoodDistribute extends Model
{
    use HasFactory;

    protected $fillable = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Food\Database\Factories\FoodDistribute::new();
    }
    public function shedassign(){
        return $this->belongsTo(ShedAssign::class);
    }
    public function foodlist(){
        return $this->belongsTo(FoodList::class);
    }
    public function assignbatch(){
        return $this->belongsTo(AssignBatch::class,'assign_batch_id','id');
    }
}
