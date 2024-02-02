<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodWaste extends Model
{
    use HasFactory;

    protected $fillable = ['assignbatch_id','foodlist_id','wasted_quantity','note'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return FoodWaste::new();
    }
    public function assignbatch()
    {
        return $this->belongsTo(AssignBatch::class);
    }
    public function foodpurchase()
    {
        return $this->belongsTo(FoodPurchase::class);
    }
}
