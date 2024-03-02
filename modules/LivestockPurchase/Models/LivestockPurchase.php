<?php

namespace Modules\LivestockPurchase\Models;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LiveStock\Models\LiveStockModel;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Supplier\Models\SupplierPayment;
use Illuminate\Database\Eloquent\Builder;

class LivestockPurchase extends Model
{
    use HasFactory;

    protected $table = 'livestock_purchases';

    protected $fillable = [
        'owner_id',
        'livestock_id',
        'livestock_variant_id',
        'supplier_id',
        'purchased_date',
        'bill_no',
        'note',
        'unit_price',
        'quantity',
        'discount',
        'total',
    ];

    protected $casts = [
        'purchased_date'=> 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function suppliers()

    {
        return $this->belongsTo(Supplier::class,'supplier_id','id');
    }

    public function livestock()

    {
        return $this->hasOne(LiveStockModel::class, 'id','livestock_id');
    }

    public function variant()

    {
        return $this->hasOne(LivestockVariant::class, 'id','livestock_variant_id');
    }

    public function supplierpayment()
    {
        return $this->hasMany(SupplierPayment::class);
    }

}
