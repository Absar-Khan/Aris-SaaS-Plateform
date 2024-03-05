<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Shed\Models\ShedAssign;
use Illuminate\Database\Eloquent\Builder;

class AssignBatch extends Model
{
    use HasFactory;
    protected $table = 'assign_batches';
    protected $fillable = [
        'owner_id',
        'foodlist_id',
        'shedassign_id',
        'demand',
        'instock_quantity',
        'description',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function foodlist()
    {
        return $this->belongsTo(FoodList::class,'foodlist_id');
    }
    public function shedassign()
    {
        return $this->belongsTo(ShedAssign::class);
    }

    public function fooddistribute()
    {
        return $this->hasMany(FoodDistribute::class, 'assignbatch_id','assignbatch_id');
    }

    public function foodwaste()
    {
        return $this->hasMany(FoodWaste::class);
    }
}
