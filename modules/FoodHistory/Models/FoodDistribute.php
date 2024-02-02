<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodDistribute extends Model
{
    use HasFactory;

    protected $fillable = ['assignbatch_id','distribute_date','distribute_quantity','note'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return FoodDistribute::new();
    }

    public function assignbatch()
    {
        return $this->belongsTo(AssignBatch::class);
    }
}
