<?php

namespace Modules\Food\Models;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FoodSupplier extends Model
{
    use HasFactory;

    protected $fillable = ['supplier_id','date','sub_total','paid_amount','paid_by','ref_no','description','note'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        // return \Modules\Food\Database\Factories\FoodSupplier::new();
    }
    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }
    public function foodpurchase(){
        return $this->belongsTo(FoodPurchase::class);
    }

}
