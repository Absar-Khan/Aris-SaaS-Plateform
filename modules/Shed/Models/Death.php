<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Death extends Model
{
    use HasFactory;

    protected $table = 'deaths';

    protected $fillable = [
        'owner_id',
        'assign_shed_id',
        'quantity',
        'date',
        'reason'
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function shed_assign()

    {
        return $this->belongsTo(ShedAssign::class, 'assign_shed_id', 'id');
    }

}
