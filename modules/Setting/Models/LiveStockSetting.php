<?php

namespace Modules\Setting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class LiveStockSetting extends Model
{
    use HasFactory;

    protected $table = 'live_stock_settings';
    protected $fillable = ['owner_id', 'name', 'currency', 'title', 'unit', 'address', 'date', 'phone', 'login', 'email', 'image'];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

}
