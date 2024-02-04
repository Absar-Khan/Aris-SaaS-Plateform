<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Setting\Models\Unit;

class Vaccine extends Model
{
    use HasFactory;

    protected $table = 'vaccines';

    protected $fillable = [
        'unit_id',
        'name',
        'description',
        'status'
    ];

    public function unit()

    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function purchases()

    {
        return $this->hasMany(VaccinePurchase::class, 'vaccine_id', 'id');
    }
}
