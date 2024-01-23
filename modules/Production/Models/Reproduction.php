<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Shed\Models\ShedAssign;

class Reproduction extends Model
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
        return Reproduction::new();
    }

    public function shedassign()
    {
        return $this->belongsTo(ShedAssign::class);
    }
    public function livestockvariant()
    {
        return $this->belongsTo(LivestockVariant::class);
    }
}
