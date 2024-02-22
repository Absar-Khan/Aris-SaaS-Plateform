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

    public function product()
    {
        return $this->hasMany(Product::class);
    }
    public function foodlist()
    {
        return $this->hasOne(FoodList::class);
    }
}
