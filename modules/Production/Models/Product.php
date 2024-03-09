<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Setting\Models\Unit;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $fillable = [
        'owner_id',
        'productioncategory_id',
        'unit_id',
        'name',
        'selling_price',
        'description'
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function productioncategory()
    {
        return $this->belongsTo(ProductionCategory::class,'productioncategory_id','id');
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
    public function productionwaste()
    {
        return $this->hasMany(ProductionWaste::class);
    }
}
