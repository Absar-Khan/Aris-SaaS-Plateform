<?php

namespace Modules\Setting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FoodHistory\Models\FoodList;
use Modules\Production\Models\Product;

class Unit extends Model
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
        // return \Modules\Setting\Database\Factories\Unit::new();
    }
    public function product()
    {
        return $this->hasMany(Product::class);
    }
    public function foodlist()
    {
        return $this->hasOne(FoodList::class);
    }
}
