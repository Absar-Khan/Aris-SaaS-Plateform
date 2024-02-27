<?php

namespace Modules\Vaccine\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class VaccineRouting extends Model
{
    use HasFactory;

    protected $table = 'vaccine_routings';

    protected $fillable = [
        'owner_id',
        'name',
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
}
