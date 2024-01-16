<?php

namespace Modules\Food\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
    public function assignbatch(){
        return $this->belongsTo(AssignBatch::class);
    }
}
