<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockVariant\Models\LivestockVariant;
use Illuminate\Database\Eloquent\Builder;

class AssignVaccine extends Model
{
    use HasFactory;

    protected $table = 'assign_vaccines';

    protected $fillable = [
        'owner_id',
        'variant_id',
        'vaccine_id',
        'vaccine_routing_id',
        'vaccination_days',
        'description',
    ];

    protected $casts = [
        'vaccine_routing_id' => 'json',
        'vaccination_days' => 'json',
        'description' => 'json',
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function variant()

    {
        return $this->belongsTo(LivestockVariant::class);
    }

    public function vaccine()

    {
        return $this->hasOne(Vaccine::class, 'id','vaccine_id');
    }

    public function vaccineRoute()

    {
        return $this->belongsTo(VaccineRouting::class);
    }
}
