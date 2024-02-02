<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductionWaste extends Model
{
    use HasFactory;

    protected $fillable = ['assignproduct_id','product_id','wasted_quantity','wasted_date','note'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return ProductionWaste::new();
    }

    public function assignproduct()
    {
        return $this->belongsTo(AssignProduct::class);
    }
}
