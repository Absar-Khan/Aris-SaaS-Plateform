<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Shed\Models\Shed;
use Illuminate\Database\Eloquent\Builder;

class VaccinationSchedule extends Model
{
    use HasFactory;

    protected $table = 'vaccination_schedules';

    protected $fillable = [
        'owner_id',
        'vaccine_id',
        'variant_id',
        'shed_id',
        'scheduled_date',
        'administered_date',
        'last_vaccine_issue_date',
        'last_vaccinated',
        'next_vaccination',
    ];
    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function vaccine() {
        return $this->belongsTo(Vaccine::class);
    }

    public function variant() {
        return $this->belongsTo(LivestockVariant::class);
    }

    public function shed() {
        return $this->belongsTo(Shed::class);
    }

}
