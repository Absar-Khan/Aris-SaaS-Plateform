<?php

namespace Modules\LivestockVariant\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Modules\Production\Models\Reproduction;
use Modules\Shed\Models\ShedAssign;
use Illuminate\Database\Eloquent\Builder;

class LivestockVariant extends Model
{
    use HasFactory;

    protected $table = 'livestock_variants';

    protected $fillable = ['owner_id','livestock_id','title','description'];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function livestock()

    {
        return $this->belongsTo(LiveStockModel::class, 'livestock_id','id');

    }

    public function purchased()

    {
        return $this->hasMany(LivestockPurchase::class, 'livestock_variant_id','id');
    }

    public function assigned()

    {
        return $this->hasMany(ShedAssign::class, 'livestock_variant_id','id');
    }
    public function reproduction()
    {
        return $this->hasMany(Reproduction::class);
    }
}
