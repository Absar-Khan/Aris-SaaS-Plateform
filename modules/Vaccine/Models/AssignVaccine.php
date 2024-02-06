<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockVariant\Models\LivestockVariant;

class AssignVaccine extends Model
{
    use HasFactory;

    protected $table = 'assign_vaccines';

    protected $fillable = [
        'variant_id',
        'vaccine_id',
        'vaccine_routing_id',
        'vaccination_days',
        'description',
    ];

    // Add relationships if necessary
    public function variant()
    {
        return $this->belongsTo(LivestockVariant::class);
    }

    public function vaccine()
    {
        return $this->belongsTo(Vaccine::class);
    }

    public function vaccineRoute()
    {
        return $this->belongsTo(VaccineRouting::class);
    }
}
