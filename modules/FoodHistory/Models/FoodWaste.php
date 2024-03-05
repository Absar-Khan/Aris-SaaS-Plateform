<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class FoodWaste extends Model
{
    use HasFactory;

    protected $table = 'food_wastes';

    protected $fillable = [
        'owner_id',
        'foodpurchase_id',
        'foodlist_id',
        'wasted_quantity',
        'note',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function assignbatch()
    {
        return $this->belongsTo(AssignBatch::class);
    }
    public function foodpurchase()
    {
        return $this->belongsTo(FoodPurchase::class, 'foodpurchase_id','id');
    }
}
