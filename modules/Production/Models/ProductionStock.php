<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Shed\Models\ShedAssign;

class ProductionStock extends Model
{
    use HasFactory;

    protected $fillable = ['aasignproduct_id','production_quantity','date','description'];

    /**z
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return ProductionStock::new();
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function shedassign()
    {
        return $this->belongsTo(ShedAssign::class);
    }
      public function assignproduct()
      {
        return $this->belongsTo(AssignProduct::class);
      }
}
