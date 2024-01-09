<?php

namespace Modules\Production\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Client\Models\Client;

class ProductSalePurchase extends Model
{
    use HasFactory;

    protected $fillable = ['product_id','unit_price','quantity','discount','total'];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return ProductSalePurchase::new();
    }
   public function product()
   {
    return  $this->belongsTo(Product::class);
   }
   public function client()
   {
    return $this->belongsTo(Client::class);
   }
}
