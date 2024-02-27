<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Client\Models\Client;
use Illuminate\Database\Eloquent\Builder;

class ProductSalePurchase extends Model
{
    use HasFactory;
    protected $table = 'product_sale_purchases';
    protected $fillable = ['owner_id', 'product_id', 'client_id', 'purchase_date', 'note', 'unit_price', 'quantity', 'discount', 'total'];
    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope('owner_id', function (Builder $builder) {
            $builder->where('owner_id', session('current_restaurant_id'));
        });
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
