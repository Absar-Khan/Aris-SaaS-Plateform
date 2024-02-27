<?php

namespace Modules\Shed\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Shed extends Model
{
    use HasFactory;

    protected $table = 'sheds';

    protected $fillable = [
        'owner_id',
        'sh_no',
        'title',
        'type',
        'date',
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


    public function assignSheds()
    {
        return $this->hasMany(ShedAssign::class, 'shed_id');
    }
}
