<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Shed\Models\ShedAssign;

class AssignProduct extends Model
{
    use HasFactory;

    protected $fillable = [];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return AssignProduct::new();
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
