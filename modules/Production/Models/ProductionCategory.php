<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class ProductionCategory extends Model
{
    use HasFactory;

    protected $table = 'production_categories';
    protected $fillable = [
        'owner_id',
        'name',
        'description'
    ];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function product()
    {
        return $this->hasMany(Product::class);
    }
}
