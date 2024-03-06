<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class FoodDistribute extends Model
{
    use HasFactory;
    protected $table = 'food_distributes';

    protected $fillable = [
        'owner_id',
        'assignbatch_id',
        'foodlist_id',
        'distribute_date',
        'distribute_quantity',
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
        return $this->belongsTo(AssignBatch::class, 'assignbatch_id','id');
    }
}
