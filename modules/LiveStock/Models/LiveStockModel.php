<?php

namespace Modules\LiveStock\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Modules\LivestockVariant\Models\LivestockVariant;
use Illuminate\Database\Eloquent\Builder;

class LiveStockModel extends Model
{
    use HasFactory;

    protected $table = 'livestocks';

    protected $fillable = ['owner_id', 'type_id', 'name', 'description'];


    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }


    public function variants()
    {
        return $this->hasMany(LivestockVariant::class, 'livestock_id', 'id');
    }

    public function purchased()
    {
        return $this->hasMany(LivestockPurchase::class, 'livestock_id', 'id');
    }

}
