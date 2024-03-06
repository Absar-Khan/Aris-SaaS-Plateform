<?php

namespace Modules\Supplier\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Illuminate\Database\Eloquent\Builder;

class SupplierPayment extends Model
{
    use HasFactory;

    protected $table = 'supplier_payments';
    protected $fillable = [
        'owner_id',
        'supplier_id',
        'purchase_id',
        'amount',
        'paid_by',
        'ref_no',
        'date',
        'description',
    ];

    protected $casts = [
        'date'=> 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function livestockpurchase()
    {
        return $this->belongsTo(LivestockPurchase::class,'purchase_id','id');
    }

    public function foodpurchase()
    {
        return $this->belongsTo(FoodPurchase::class);
    }
}
