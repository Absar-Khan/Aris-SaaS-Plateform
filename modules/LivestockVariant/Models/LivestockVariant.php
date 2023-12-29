<?php

namespace Modules\LivestockVariant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Modules\Shed\Models\ShedAssign;

class LivestockVariant extends Model
{
    use HasFactory;

    protected $table = 'livestock_variants';

    protected $fillable = ['livestock_id','title','description'];

    public function livestock()

    {
        return $this->belongsTo(LiveStockModel::class, 'id','livestock_id');
    }

    public function purchased()

    {
        return $this->hasMany(LivestockPurchase::class, 'livestock_variant_id','id');
    }

    public function assigned()

    {
        return $this->hasMany(ShedAssign::class, 'livestock_variant_id','id');
    }
}
