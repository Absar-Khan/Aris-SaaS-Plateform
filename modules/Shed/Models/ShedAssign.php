<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Production\Models\AssignProduct;
use Modules\Production\Models\ProductionStock;

class ShedAssign extends Model
{
    use HasFactory;

    protected $table = 'assign_sheds';

    protected $fillable = [
        'stock_id',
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

    public function shed()

    {
        return $this->belongsTo(Shed::class, 'shed_id', 'id');
    }

    public function assignproduct()

    {
        return $this->hasMany(AssignProduct::class);
    }
    public function assignbatch()
    {
        return $this->hasMany(AssignBatch::class);
    }
public function fooddistribute(){
    return $this->hasMany(FoodDistribute::class);
}

    public function productionstock()

    {
        return $this->hasMany(ProductionStock::class);
    }

    public function livestock()

    {
        return $this->belongsTo(LiveStockModel::class);
    }

    public function variant()

    {
        return $this->belongsTo(LivestockVariant::class, 'livestock_variant_id', 'id');
    }

    public function deaths()

    {
        return $this->hasMany(Death::class, 'assign_shed_id','id');
    }
}
