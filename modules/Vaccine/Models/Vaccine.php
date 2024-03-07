<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Setting\Models\Unit;
use Illuminate\Database\Eloquent\Builder;

class Vaccine extends Model
{
    use HasFactory;

    protected $table = 'vaccines';

    protected $fillable = [
        'owner_id',
        'unit_id',
        'name',
        'assigned_quantity',
        'used_quantity',
        'wasted_quantity',
        'instock_quantity',
        'description',
        'status'
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function unit()

    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function assignVaccines()

    {
        return $this->hasMany(AssignVaccine::class, 'vaccine_id', 'id');
    }

    public function purchases()

    {
        return $this->hasMany(VaccinePurchase::class, 'vaccine_id', 'id');
    }
}
