<?php

namespace Modules\Client\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Production\Models\ProductSalePurchase;
use Modules\Sale\Models\Sale;
use Illuminate\Database\Eloquent\Builder;

class Client extends Model
{
    use HasFactory;

    protected $fillable = ['owner_id','name','email','phone','address','description','image'];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }

    public function clientpayment()

    {
        return $this->hasMany(ClientPayment::class);
    }

    public function productsalepurchase()

    {
        return $this->hasMany(ProductSalePurchase::class);
    }

    public function livestocksale()
    {
        return $this->hasMany(Sale::class);
    }
}
