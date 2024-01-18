<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Setting\Models\Unit;

class Product extends Model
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
        return Product::new();
    }
    public function productioncategory()
    {
        return $this->belongsTo(ProductionCategory::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function assignproduct()
    {
        return $this->hasMany(AssignProduct::class);
    }
    public function productsalepurchase()
    {
        return $this->hasMany(ProductSalePurchase::class);
    }
    public function productionstock()
    {
        return $this->hasMany(ProductionStock::class);
    }
}
