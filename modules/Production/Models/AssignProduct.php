<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Shed\Models\ShedAssign;
use Illuminate\Database\Eloquent\Builder;

class AssignProduct extends Model
{
    use HasFactory;
    protected $table = 'assign_products';
    protected $fillable = [
        'owner_id',
        'product_id',
        'shedassign_id',
        'description'
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function product()

    {
        return $this->belongsTo(Product::class);
    }
    public function shedassign()
    {
        return $this->belongsTo(ShedAssign::class);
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
