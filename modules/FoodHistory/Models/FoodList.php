<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Setting\Models\Unit;
use Illuminate\Database\Eloquent\Builder;

class FoodList extends Model
{
    use HasFactory;
    protected $table = 'food_lists';
    protected $fillable = [
        'owner_id',
        'unit_id',
        'name',
        'description',
    ];
    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
    public function assignbatch()
    {
        return $this->hasMany(AssignBatch::class,'foodlist_id');
    }
    public function foodpurchase()
    {
        return $this->hasMany(FoodPurchase::class);
    }
}
