<?php

namespace Modules\Setting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FoodHistory\Models\FoodList;
use Modules\Production\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';
    protected $fillable = ['owner_id','name','description'];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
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
