<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Setting\Models\Unit;

class Vaccine extends Model
{
    use HasFactory;

    protected $table = 'vaccines';

    protected $fillable = [
        'unit_id',
        'name',
        'assigned_quantity',
        'used_quantity',
        'wasted_quantity',
        'instock_quantity',
        'description',
        'status'
    ];

    public function unit()

    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function assignVaccines()

    {
        return $this->hasMany(AssignVaccine::class, 'vaccine_id', 'id');
    }
}
