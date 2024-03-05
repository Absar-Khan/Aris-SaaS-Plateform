<?php

namespace Modules\FoodHistory\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Supplier\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Modules\Supplier\Models\SupplierPayment;

class FoodPurchase extends Model
{
    use HasFactory;

    protected $table = 'food_purchases';
    protected $fillable = [
        'owner_id',
        'foodlist_id',
        'supplier_id',
        'purchase_date',
        'note',
        'unit_price',
        'quantity',
        'discount',
        'total',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function foodlist()
    {
        return $this->belongsTo(FoodList::class);
    }
    Public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function distributes()
    {
        return $this->hasMany(FoodDistribute::class, 'foodlist_id', 'foodlist_id');
    }
    public function foodwastes()
    {
        return $this->hasMany(FoodWaste::class, 'foodlist_id', 'foodlist_id');
    }

    public function supplierpayment()
    {
        return $this->hasMany(SupplierPayment::class);
    }
}
