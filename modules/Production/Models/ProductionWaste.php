<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class ProductionWaste extends Model
{
    use HasFactory;

    protected $table = 'production_wastes';
    protected $fillable = [
        'owner_id',
        'assignproduct_id',
        'product_id',
        'wasted_quantity',
        'wasted_date',
        'note',
    ];
    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function assignproduct()
    {
        return $this->belongsTo(AssignProduct::class);
    }
}
