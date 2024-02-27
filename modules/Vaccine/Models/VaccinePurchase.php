<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Supplier\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;

class VaccinePurchase extends Model
{
    use HasFactory;

    protected $table = 'vaccine_purchases';

    protected $fillable = [
        'owner_id',
        'vaccine_id',
        'supplier_id',
        'purchased_date',
        'note',
        'unit_price',
        'quantity',
        'discount',
        'total'
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function vaccine()

    {
        return $this->belongsTo(Vaccine::class, 'vaccine_id', 'id');
    }

    public function supplier()

    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }
}
