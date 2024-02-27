<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\LivestockVariant\Models\LivestockVariant;
use Modules\Shed\Models\ShedAssign;
use Illuminate\Database\Eloquent\Builder;

class Reproduction extends Model
{
    use HasFactory;

    protected $table = 'reproductions';
    protected $fillable = [
        'owner_id',
        'shedassign_id',
        'livestockvariant_id',
        'birth_quantity',
        'birth_date',
        'new_shed_id',
        'new_batch_no',
        'new_batch_title',
        'selling_price',
        'assign_date',
        'description',
    ];
    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function shedassign()
    {
        return $this->belongsTo(ShedAssign::class);
    }
    public function livestockvariant()
    {
        return $this->belongsTo(LivestockVariant::class);
    }
}
