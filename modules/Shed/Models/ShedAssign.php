<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FoodHistory\Models\Assignbatch;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Production\Models\AssignProduct;
use Modules\Production\Models\ProductionStock;
use Modules\Production\Models\Reproduction;
use Modules\Vaccine\Models\AssignVaccine;
use Illuminate\Database\Eloquent\Builder;

class ShedAssign extends Model
{
    use HasFactory;

    protected $table = 'assign_sheds';

    protected $fillable = [
        'owner_id',
        'livestock_id',
        'livestock_variant_id',
        'shed_id',
        'batch_no',
        'batch_title',
        'assigned_quantity',
        'sale_quantity',
        'death_quantity',
        'instock_quantity',
        'assigned_date',
        'description',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function shed()

    {
        return $this->belongsTo(Shed::class, 'shed_id', 'id');
    }

    public function assignproduct()

    {
        return $this->hasMany(AssignProduct::class);
    }

    public function productionstock()

    {
        return $this->hasMany(ProductionStock::class);
    }

    public function livestock()

    {
        return $this->belongsTo(LiveStockModel::class, 'livestock_id');
    }


    public function variant()

    {
        return $this->belongsTo(LivestockVariant::class, 'livestock_variant_id', 'id');
    }

    public function reproduction()
    {
        return $this->hasMany(Reproduction::class);
    }

    public function deaths()

    {
        return $this->hasMany(Death::class, 'assign_shed_id', 'id');
    }
    public function assignbatch()
    {
        return $this->hasMany(Assignbatch::class);
    }

    public function assignVaccine()
    {
        return $this->belongsTo(AssignVaccine::class, 'livestock_variant_id', 'variant_id');
    }
}
