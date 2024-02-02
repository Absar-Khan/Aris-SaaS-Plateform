<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Shed\Models\ShedAssign;

class AssignBatch extends Model
{
    use HasFactory;

    protected $fillable = ['foodlist_id', 'shedassign_id', 'demand', 'description'];


    protected static function newFactory()
    {
        return AssignBatch::new();
    }
    public function foodlist()
    {
        return $this->belongsTo(FoodList::class,'foodlist_id');
    }
    public function shedassign()
    {
        return $this->belongsTo(ShedAssign::class);
    }

    public function fooddistribute()
    {
        return $this->hasMany(FoodDistribute::class);
    }

    public function foodwaste()
    {
        return $this->hasMany(FoodWaste::class);
    }
}
