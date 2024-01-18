<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Food\Models\AssignBatch;
use Modules\Food\Models\FoodDistribute;
use Modules\Food\Models\FoodList;
use Modules\Production\Models\AssignProduct;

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
        'assigned_date',
        'description',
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

}
